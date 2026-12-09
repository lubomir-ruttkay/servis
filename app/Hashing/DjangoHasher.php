<?php

namespace App\Hashing;

use Illuminate\Contracts\Hashing\Hasher;

class DjangoHasher implements Hasher
{
    public function info($hashedValue): array
    {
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
        if (empty($hashedValue)) {
            return false;
        }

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