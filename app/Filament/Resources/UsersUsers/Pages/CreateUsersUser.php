<?php

namespace App\Filament\Resources\UsersUsers\Pages;

use App\Filament\Resources\UsersUsers\UsersUserResource;
use App\Models\UsersUser;
use App\Services\PasswordSecurityService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class CreateUsersUser extends CreateRecord
{
    protected static string $resource = UsersUserResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $rawNewPassword = (string) ($data['new_password'] ?? '');
        unset($data['new_password']);

        if ($rawNewPassword === '') {
            throw ValidationException::withMessages([
                'data.new_password' => ['Heslo je povinné.'],
            ]);
        }

        $targetUser = new UsersUser();
        $targetUser->setAttribute('is_superuser', (bool) ($data['is_superuser'] ?? false));
        $targetUser->setAttribute('is_staff', (bool) ($data['is_staff'] ?? false));

        /** @var PasswordSecurityService $passwordSecurity */
        $passwordSecurity = app(PasswordSecurityService::class);
        $errors = $passwordSecurity->validateNewPassword($targetUser, $rawNewPassword);

        if (!empty($errors)) {
            throw ValidationException::withMessages([
                'data.new_password' => $errors,
            ]);
        }

        $data['password'] = config('auth_security.rehash_to_argon2id.enabled', false)
            ? $passwordSecurity->makeArgon2id($rawNewPassword)
            : Hash::make($rawNewPassword);

        $data['first_name'] = $data['first_name'] ?? '';
        $data['last_name'] = $data['last_name'] ?? '';
        $data['email'] = $data['email'] ?? '';
        $data['phone'] = $data['phone'] ?? '';
        $data['date_joined'] = $data['date_joined'] ?? now();

        return $data;
    }

    protected function afterCreate(): void
    {
        $record = $this->getRecord();
        if (!$record instanceof Authenticatable) {
            return;
        }

        $hash = (string) $record->getAuthPassword();
        $keepLimit = (int) config('auth_security.password_history.keep', 10);

        if ($hash !== '' && $keepLimit > 0) {
            DB::table('password_histories')->insert([
                'user_id' => (int) $record->getAuthIdentifier(),
                'password' => $hash,
                'created_at' => now(),
            ]);
        }
    }
}