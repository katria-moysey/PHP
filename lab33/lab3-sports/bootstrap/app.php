<?php

// bootstrap/app.php — фрагмент реєстрації middleware
// Вставити у ->withMiddleware(...) існуючого файлу

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Inertia middleware (вже є у starter kit)
        $middleware->web(append: [
            \App\Http\Middleware\HandleInertiaRequests::class,
            \Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets::class,
        ]);

        // Кастомні middleware aliases
        $middleware->alias([
            'membership.active' => \App\Http\Middleware\EnsureMembershipActive::class,
            'log.duration'      => \App\Http\Middleware\LogRequestDuration::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
