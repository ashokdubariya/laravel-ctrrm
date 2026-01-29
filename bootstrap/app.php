<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Global middleware
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);
        $middleware->append(\App\Http\Middleware\RedirectIfNotInstalled::class);
        $middleware->append(\App\Http\Middleware\SetTenantTimezone::class);
        
        // Route middleware aliases
        $middleware->alias([
            'tenant' => \App\Http\Middleware\TenantScope::class,
            'installer.redirect' => \App\Http\Middleware\RedirectIfInstalled::class,
            'installer.check' => \App\Http\Middleware\RedirectIfNotInstalled::class,
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'throttle.login' => \App\Http\Middleware\ThrottleLogins::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
