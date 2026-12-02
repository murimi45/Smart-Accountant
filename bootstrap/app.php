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
        $middleware->alias([
            'school' => \App\Http\Middleware\EnsureUserIsAuthenticated::class,
            'tenant' => \App\Http\Middleware\EnsureUserHasSchool::class,
            'module' => \App\Http\Middleware\EnsureModuleEnabled::class,
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            '2fa' => \App\Http\Middleware\EnsureTwoFactorPassed::class,

        ]);
    })
    ->withMiddleware(function (Middleware $middleware) {
    $middleware->validateCsrfTokens(except: [
        'payment/confirm',
        'payment/validate',
    ]);
})
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->withProviders([
        App\Providers\FortifyServiceProvider::class,
    ])->create();
