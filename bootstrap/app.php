<?php

use App\Providers\ViewServiceProvider;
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
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);

        // Daftarkan alias 'role' agar bisa dipakai di web.php
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleCheck::class,
        ]);

        // Arahkan tamu ke halaman login
        $middleware->redirectGuestsTo(fn () => route('login'));
    })

    ->withProviders([
        ViewServiceProvider::class,
    ])

    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();