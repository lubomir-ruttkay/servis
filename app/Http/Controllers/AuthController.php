<?php

namespace App\Http\Controllers;

use App\Services\LoginRateLimiterService;
use App\Services\PasswordSecurityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(
        private readonly PasswordSecurityService $passwordSecurity,
        private readonly LoginRateLimiterService $loginRateLimiter
    ) {}

    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $ip = (string) $request->ip();

        if ($lockMessage = $this->loginRateLimiter->checkLimit($credentials['username'], $ip)) {
            return back()
                ->withErrors(['username' => $lockMessage])
                ->onlyInput('username');
        }

        if (Auth::attempt([
            'username' => $credentials['username'],
            'password' => $credentials['password'],
            'is_active' => true,
        ], false)) {
            $this->loginRateLimiter->clearAccount($credentials['username']);

            $user = Auth::user();
            if ($user !== null) {
                $this->passwordSecurity->rehashIfNeeded($user, $credentials['password']);
            }

            $request->session()->regenerate();

            return redirect()->intended(route('homepage'));
        }

        $this->loginRateLimiter->hit($credentials['username'], $ip);

        return back()
            ->withErrors(['username' => 'Nesprávne prihlasovacie meno alebo heslo.'])
            ->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function updatePassword(Request $request)
    {
        $user = $request->user();
        if ($user === null) {
            abort(401);
        }

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'confirmed'],
        ]);

        $this->passwordSecurity->changePassword(
            user: $user,
            currentPlainPassword: $validated['current_password'],
            newPlainPassword: $validated['password'],
            currentErrorKey: 'current_password',
            newErrorKey: 'password'
        );

        $request->session()->regenerate();

        return back()->with('status', 'Heslo bolo úspešne zmenené.');
    }    
}
