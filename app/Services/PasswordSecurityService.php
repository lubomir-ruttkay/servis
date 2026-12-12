<?php

namespace App\Services;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class PasswordSecurityService
{
    public function makeArgon2id(string $plainPassword): string
    {
        return Hash::driver('argon2id')->make($plainPassword, [
            'memory' => (int) config('auth_security.rehash_to_argon2id.memory', 65536),
            'time' => (int) config('auth_security.rehash_to_argon2id.time', 4),
            'threads' => (int) config('auth_security.rehash_to_argon2id.threads', 1),
        ]);
    }

    public function rehashIfNeeded(Authenticatable $user, string $plainPassword): void
    {
        if (!config('auth_security.rehash_to_argon2id.enabled', false)) {
            return;
        }

        $currentHash = (string) $user->getAuthPassword();
        if ($currentHash === '') {
            return;
        }

        $options = [
            'memory' => (int) config('auth_security.rehash_to_argon2id.memory', 65536),
            'time' => (int) config('auth_security.rehash_to_argon2id.time', 4),
            'threads' => (int) config('auth_security.rehash_to_argon2id.threads', 1),
        ];

        $info = password_get_info($currentHash);
        $isAlreadyArgon2id = ($info['algoName'] ?? null) === 'argon2id';

        if ($isAlreadyArgon2id && !password_needs_rehash($currentHash, PASSWORD_ARGON2ID, $options)) {
            return;
        }

        $newHash = $this->makeArgon2id($plainPassword);
        $keepLimit = (int) config('auth_security.password_history.keep', 10);

        DB::transaction(function () use ($user, $currentHash, $newHash, $keepLimit) {
            $this->pushHistoryHash((int) $user->getAuthIdentifier(), $currentHash, $keepLimit);

            $user->forceFill([
                'password' => $newHash,
            ])->save();
        });
    }

    public function isPrivilegedUser(Authenticatable $user): bool
    {
        $isSuperuser = (bool) data_get($user, 'is_superuser', false);
        $isStaff = (bool) data_get($user, 'is_staff', false);

        return $isSuperuser || $isStaff;
    }

    public function requiredMinLength(Authenticatable $user): int
    {
        if ($this->isPrivilegedUser($user)) {
            return (int) config('auth_security.password_policy.privileged_min_length', 20);
        }

        return (int) config('auth_security.password_policy.min_length', 15);
    }

    /**
     * Vráti zoznam chýb pre nové heslo (prázdne pole = heslo je v poriadku).
     *
     * @return array<int, string>
     */
    public function validateNewPassword(Authenticatable $user, string $newPlainPassword): array
    {
        $errors = [];
        $minLength = $this->requiredMinLength($user);

        if (mb_strlen($newPlainPassword, 'UTF-8') < $minLength) {
            $errors[] = "Heslo musí mať aspoň {$minLength} znakov.";
        }

        if (config('auth_security.password_policy.require_digit', true) && !preg_match('/\p{Nd}/u', $newPlainPassword)) {
            $errors[] = 'Heslo musí obsahovať aspoň jednu číslicu.';
        }

        if (config('auth_security.password_policy.require_lowercase', true) && !preg_match('/\p{Ll}/u', $newPlainPassword)) {
            $errors[] = 'Heslo musí obsahovať aspoň jedno malé písmeno.';
        }

        if (config('auth_security.password_policy.require_uppercase', true) && !preg_match('/\p{Lu}/u', $newPlainPassword)) {
            $errors[] = 'Heslo musí obsahovať aspoň jedno veľké písmeno.';
        }

        if (
            config('auth_security.password_policy.require_special', true)
            && !preg_match('/[^\p{L}\p{Nd}]/u', $newPlainPassword)
        ) {
            $errors[] = 'Heslo musí obsahovať aspoň jeden špeciálny znak.';
        }

        if ($this->isPasswordReused($user, $newPlainPassword)) {
            $keepLimit = (int) config('auth_security.password_history.keep', 10);
            $errors[] = "Nové heslo sa nesmie zhodovať s aktuálnym heslom ani s jedným z posledných {$keepLimit} hesiel.";
        }

        return $errors;
    }

    public function isPasswordReused(Authenticatable $user, string $plainPassword): bool
    {
        $keepLimit = (int) config('auth_security.password_history.keep', 10);

        $currentHash = (string) $user->getAuthPassword();
        if ($currentHash !== '' && Hash::check($plainPassword, $currentHash)) {
            return true;
        }

        $recentHashes = DB::table('password_histories')
            ->where('user_id', $user->getAuthIdentifier())
            ->orderByDesc('id')
            ->limit($keepLimit)
            ->pluck('password');

        foreach ($recentHashes as $hash) {
            if (is_string($hash) && $hash !== '' && Hash::check($plainPassword, $hash)) {
                return true;
            }
        }

        return false;
    }

    public function setNewPassword(Authenticatable $user, string $newPlainPassword): void
    {
        $keepLimit = (int) config('auth_security.password_history.keep', 10);
        $previousHash = (string) $user->getAuthPassword();
        $newHash = config('auth_security.rehash_to_argon2id.enabled', false)
            ? $this->makeArgon2id($newPlainPassword)
            : Hash::make($newPlainPassword);

        DB::transaction(function () use ($user, $previousHash, $newHash, $keepLimit) {
            if ($previousHash !== '') {
                $this->pushHistoryHash((int) $user->getAuthIdentifier(), $previousHash, $keepLimit);
            }

            $user->forceFill([
                'password' => $newHash,
            ])->save();
        });
    }

    /**
     * Overí aktuálne heslo, skontroluje politiku nového hesla a uloží ho.
     *
     * @throws ValidationException
     */
    public function changePassword(
        Authenticatable $user,
        string $currentPlainPassword,
        string $newPlainPassword,
        string $currentErrorKey = 'current_password',
        string $newErrorKey = 'password'
    ): void {
        if (!Hash::check($currentPlainPassword, (string) $user->getAuthPassword())) {
            throw ValidationException::withMessages([
                $currentErrorKey => ['Aktuálne heslo nie je správne.'],
            ]);
        }

        $errors = $this->validateNewPassword($user, $newPlainPassword);
        if (!empty($errors)) {
            throw ValidationException::withMessages([
                $newErrorKey => $errors,
            ]);
        }

        $this->setNewPassword($user, $newPlainPassword);
    }

    private function pushHistoryHash(int $userId, string $hash, int $keepLimit): void
    {
        if ($keepLimit <= 0 || $hash === '') {
            return;
        }

        $lastHash = DB::table('password_histories')
            ->where('user_id', $userId)
            ->orderByDesc('id')
            ->value('password');

        if ($lastHash !== $hash) {
            DB::table('password_histories')->insert([
                'user_id' => $userId,
                'password' => $hash,
                'created_at' => now(),
            ]);
        }

        $keepIds = DB::table('password_histories')
            ->where('user_id', $userId)
            ->orderByDesc('id')
            ->limit($keepLimit)
            ->pluck('id');

        DB::table('password_histories')
            ->where('user_id', $userId)
            ->when($keepIds->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $keepIds))
            ->delete();
    }

/**
     * Nastaví nové heslo používateľovi (napr. pri editácii záznamu v administrácii)
     * s kontrolou politiky a histórie hesiel.
     *
     * @throws ValidationException
     */
    public function adminSetPassword(
        Authenticatable $user,
        string $newPlainPassword,
        string $errorKey = 'password'
    ): void {
        $errors = $this->validateNewPassword($user, $newPlainPassword);
        if (!empty($errors)) {
            throw ValidationException::withMessages([
                $errorKey => $errors,
            ]);
        }

        $this->setNewPassword($user, $newPlainPassword);
    }    
}