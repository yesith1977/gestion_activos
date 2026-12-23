<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

use Spatie\Permission\Middleware\RoleMiddleware;
use App\Http\Middleware\SeleccionarConexionUsuario;
use App\Http\Middleware\SeleccionarConexionApi;
use Illuminate\Session\Middleware\StartSession;

return Application::configure(basePath: dirname(__DIR__))

    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )

    ->withMiddleware(function (Middleware $middleware): void {
    // Seleccionar la conexión PostgreSQL después de iniciar la sesión.
    $middleware->insertAfterInGroup(
                'web',
            StartSession::class,
                SeleccionarConexionUsuario::class
    );

        // Registrar middleware de roles
        $middleware->alias([
           'role' => RoleMiddleware::class,
            'conexion.api' => SeleccionarConexionApi::class,
    ]);

        // Conservar la excepcion CSRF existente
        $middleware->validateCsrfTokens(
            except: [
                'api/*',
            ]
        );

    })

    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) =>
                $request->is('api/*') ||
                $request->expectsJson()
        );

    })

    ->create();
