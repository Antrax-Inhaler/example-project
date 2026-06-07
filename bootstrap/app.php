<?php

use App\Http\Middleware\BraintreeWebhook;
use App\Http\Middleware\Permissions;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
        using: function() {
            Route::prefix('api/public')
                ->middleware(['web', 'api'])
                ->group(base_path('routes/public.php'));
            Route::prefix('api/user')
                ->middleware(['web', 'api'])
                ->group(base_path('routes/user.php'));
            Route::prefix('api/admin')
                ->middleware(['web', 'api'])
                ->group(base_path('routes/admin.php'));
            Route::prefix('webhooks')
                ->group(base_path('routes/webhooks.php'));
        }
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->statefulApi();
        $middleware->trustHosts(['example-project.net', 'localhost']);
        $middleware->encryptCookies(/*Except: */[
            'wg_session', // For some crazy reason, if this gets encrypted, the overall session management doesnt work
        ]);
        $middleware->validateCsrfTokens(['api/public/health-check', 'api/public/csrf-token']);

        $middleware->remove(\Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance::class);
        $middleware->remove(\Illuminate\Routing\Middleware\SubstituteBindings::class);

        $middleware->alias([
            'braintree' => BraintreeWebhook::class,
            'permissions' => Permissions::class,
        ]);
    })
    ->withExceptions(function () {})
    ->create();
