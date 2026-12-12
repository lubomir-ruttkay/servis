<?php

namespace App\Services;

use Illuminate\Support\Facades\RateLimiter;

class LoginRateLimiterService
{
    public function accountKey(string $username): string
    {
        return 'login:account:' . sha1(mb_strtolower(trim($username)));
    }

    public function ipKey(string $ip): string
    {
        return 'login:ip:' . sha1(trim($ip));
    }

    public function checkLimit(string $username, string $ip): ?string
    {
        $accMax = (int) config('auth_security.brute_force.account.max_attempts', 5);
        $ipMax = (int) config('auth_security.brute_force.ip.max_attempts', 30);

        $ipKey = $this->ipKey($ip);
        if (RateLimiter::tooManyAttempts($ipKey, $ipMax)) {
            $seconds = RateLimiter::availableIn($ipKey);

            return "Príliš veľa pokusov o prihlásenie z tejto IP. Skúste znova o {$seconds} s.";
        }

        $normalizedUser = mb_strtolower(trim($username));
        if ($normalizedUser !== '') {
            $accountKey = $this->accountKey($normalizedUser);
            if (RateLimiter::tooManyAttempts($accountKey, $accMax)) {
                $seconds = RateLimiter::availableIn($accountKey);

                return "Účet je dočasne zablokovaný pre opakované neúspešné pokusy. Skúste znova o {$seconds} s.";
            }
        }

        return null;
    }

    public function hit(string $username, string $ip): void
    {
        $accDecay = (int) config('auth_security.brute_force.account.decay_seconds', 900);
        $ipDecay = (int) config('auth_security.brute_force.ip.decay_seconds', 900);

        RateLimiter::hit($this->ipKey($ip), $ipDecay);

        $normalizedUser = mb_strtolower(trim($username));
        if ($normalizedUser !== '') {
            RateLimiter::hit($this->accountKey($normalizedUser), $accDecay);
        }
    }

    public function clearAccount(string $username): void
    {
        $normalizedUser = mb_strtolower(trim($username));
        if ($normalizedUser !== '') {
            RateLimiter::clear($this->accountKey($normalizedUser));
        }
    }
}