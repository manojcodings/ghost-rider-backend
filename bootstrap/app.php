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
    ->withMiddleware(function (Middleware $middleware): void {
        // Sanctum SPA authentication – makes API routes stateful (session + CSRF)
        $middleware->statefulApi();

        // CORS – allow the Vite frontend to talk to this API
        $middleware->validateCsrfTokens(except: [
            'api/*', // API routes use Sanctum CSRF via X-XSRF-TOKEN header
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
