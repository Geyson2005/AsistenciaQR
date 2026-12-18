<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Registrar alias de middlewares personalizados
        $middleware->alias([
            'check.status' => \App\Http\Middleware\CheckUserStatus::class,
            'admin.only'   => \App\Http\Middleware\AdminOnly::class,
        ]);

        // Aplicar CheckUserStatus globalmente en las rutas web autenticadas
        $middleware->appendToGroup('web', [
            \App\Http\Middleware\CheckUserStatus::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();