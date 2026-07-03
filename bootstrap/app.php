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
        // Railway (y cualquier PaaS) termina SSL en su proxy. Sin esto Laravel
        // genera URLs con http:// y los formularios/assets fallan en producción.
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);

        // Permite que las vistas Blade del propio dominio (api-tester, futuras
        // llamadas fetch autenticadas) usen auth:sanctum vía cookie de sesión,
        // sin necesidad de un token Bearer.
        $middleware->statefulApi();
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
