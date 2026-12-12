<?php

return [
    'brute_force' => [
        'account' => [
            'max_attempts' => (int) env('AUTH_BF_ACCOUNT_MAX_ATTEMPTS', 5),
            'decay_seconds' => (int) env('AUTH_BF_ACCOUNT_DECAY_SECONDS', 900),
        ],
        'ip' => [
            'max_attempts' => (int) env('AUTH_BF_IP_MAX_ATTEMPTS', 15),
            'decay_seconds' => (int) env('AUTH_BF_IP_DECAY_SECONDS', 1800),
        ],
    ],

    'password_history' => [
        'keep' => (int) env('AUTH_PASSWORD_HISTORY_KEEP', 10),
    ],

    'password_policy' => [
        'min_length' => (int) env('AUTH_PASSWORD_MIN_LENGTH', 15),
        'privileged_min_length' => (int) env('AUTH_PASSWORD_PRIVILEGED_MIN_LENGTH', 20),
        'require_digit' => filter_var(env('AUTH_PASSWORD_REQUIRE_DIGIT', true), FILTER_VALIDATE_BOOL),
        'require_lowercase' => filter_var(env('AUTH_PASSWORD_REQUIRE_LOWERCASE', true), FILTER_VALIDATE_BOOL),
        'require_uppercase' => filter_var(env('AUTH_PASSWORD_REQUIRE_UPPERCASE', true), FILTER_VALIDATE_BOOL),
        'require_special' => filter_var(env('AUTH_PASSWORD_REQUIRE_SPECIAL', true), FILTER_VALIDATE_BOOL),
    ],

    // Nastaviteľné rehashovanie existujúceho (napr. Django) hashu na argon2id po úspešnom prihlásení
    'rehash_to_argon2id' => [
        'enabled' => filter_var(env('AUTH_REHASH_TO_ARGON2ID', true), FILTER_VALIDATE_BOOLEAN),
        'memory' => (int) env('AUTH_ARGON2ID_MEMORY', 65536),      // 64 MB
        'time' => (int) env('AUTH_ARGON2ID_TIME', 4),              // 4 iterácie
        'threads' => (int) env('AUTH_ARGON2ID_THREADS', 1),
    ],
];