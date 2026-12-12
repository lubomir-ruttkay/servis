<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Illuminate\Validation\ValidationException;
use Filament\Forms\Components\Hidden;
use App\Services\LoginRateLimiterService;
use App\Services\PasswordSecurityService;
use Filament\Facades\Filament;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;

class Login extends BaseLogin
{

    protected function hitRateLimit(int $maxAttempts, int $decaySeconds = 60): ?int
    {
        //vypneme vstavany Filament rate limit
        return null;
    }

    public function authenticate(): ?LoginResponse
    {
        $data = $this->form->getState();
        $username = (string) ($data['username'] ?? $data['email'] ?? '');
        $password = (string) ($data['password'] ?? '');
        $ip = (string) request()->ip();

        /** @var LoginRateLimiterService $rateLimiter */
        $rateLimiter = app(LoginRateLimiterService::class);

        if ($lockMessage = $rateLimiter->checkLimit($username, $ip)) {
            throw ValidationException::withMessages([
                'data.username' => $lockMessage,
            ]);
        }

        try {
            $response = parent::authenticate();
        } catch (ValidationException $e) {
            $rateLimiter->hit($username, $ip);
            throw $e;
        }

        $rateLimiter->clearAccount($username);

        $user = Filament::auth()->user();
        if ($user !== null && $password !== '') {
            /** @var PasswordSecurityService $passwordSecurity */
            $passwordSecurity = app(PasswordSecurityService::class);
            $passwordSecurity->rehashIfNeeded($user, $password);
        }

        return $response;
    }

    protected function getEmailFormComponent(): Component
    {
        return TextInput::make('username')
            ->label('Používateľské meno')
            ->required()
            ->autocomplete('username')
            ->autofocus();
    }

    protected function getRememberFormComponent(): Component
    {
      return Hidden::make('remember')
            ->default(false);
    }

    protected function getCredentialsFromFormData(array $data): array
    {
        return [
            'username' => $data['username'],
            'password' => $data['password'],
            'is_active' => true
        ];
    }

    protected function throwFailureValidationException(): never
    {
        throw ValidationException::withMessages([
            'data.username' => __('filament-panels::auth/pages/login.messages.failed'),
        ]);
    }
}