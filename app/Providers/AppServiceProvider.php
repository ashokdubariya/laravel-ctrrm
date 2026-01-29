<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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
        // Set default password rules for the application
        Password::defaults(function () {
            return Password::min(8)
                ->letters()     // Requires at least one letter
                ->mixedCase()   // Requires both uppercase and lowercase
                ->numbers()     // Requires at least one number
                ->symbols()     // Requires at least one symbol
                ->uncompromised(); // Checks against data breaches
        });
    }
}
