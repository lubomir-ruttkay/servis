<?php

namespace App\Hashing;

use Illuminate\Contracts\Hashing\Hasher;
use Illuminate\Support\Facades\Hash;

class DjangoHasher implements Hasher
{
    public function info($hashedValue): array
    {
        if (is_string($hashedValue) && str_starts_with($hashedValue, '$argon2id$')) {
            return password_get_info($hashedValue);
        }

        return ['algo' => null, 'algoName' => 'django_pbkdf2_sha256', 'options' => []];
    }

    public function make(#[\SensitiveParameter] $value, array $options = []): string
    {
        $iterations = 36000;
        $salt = bin2hex(random_bytes(6));
        $hash = base64_encode(hash_pbkdf2('sha256', $value, $salt, $iterations, 32, true));

        return "pbkdf2_sha256\${$iterations}\${$salt}\${$hash}";
    }

    public function check(#[\SensitiveParameter] $value, $hashedValue, array $options = []): bool
    {
        if (empty($hashedValue) || !is_string($hashedValue)) {
            return false;
        }

        // 1. Ak ide o hash vytvorený cez argon2id (alebo bcrypt), nech ho overí štandardný driver
        if (
            str_starts_with($hashedValue, '$argon2id$')
            || str_starts_with($hashedValue, '$argon2i$')
            || str_starts_with($hashedValue, '$2y$')
            || str_starts_with($hashedValue, '$2a$')
        ) {
            return password_verify($value, $hashedValue);
        }

        // 2. Pôvodný Django pbkdf2_sha256 formát
        $parts = explode('$', $hashedValue);
        if (count($parts) !== 4 || $parts[0] !== 'pbkdf2_sha256') {
            return false;
        }

        [, $iterations, $salt, $storedHash] = $parts;
        $computedHash = base64_encode(
            hash_pbkdf2('sha256', $value, $salt, (int) $iterations, 32, true)
        );

        return hash_equals($storedHash, $computedHash);
    }

    public function needsRehash($hashedValue, array $options = []): bool
    {
        return false;
    }
}