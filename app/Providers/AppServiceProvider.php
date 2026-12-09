<?php

namespace App\Providers;

use App\Hashing\DjangoHasher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Hash::extend('django', fn () => new DjangoHasher());

        // Aby v Twig šablónach fungovalo {{ user.is_superuser }} rovnako ako v Djangu
        View::composer('*', function ($view) {
            $view->with('user', Auth::user());
        });
    }
}
