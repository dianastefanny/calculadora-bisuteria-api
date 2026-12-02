<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // En Koyeb las peticiones llegan por HTTPS a su proxy, que las pasa
        // al contenedor por HTTP. Confiar en el proxy hace que Laravel use
        // el esquema y el host originales, para que las URLs que genera
        // (como image_url de los diseños) salgan con https://.
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Errores generados por Laravel, no por los controladores, cuyo texto
        // por defecto está en inglés. La app muestra el campo "message" al
        // usuario, así que en las rutas de la API se responden en español.
        $api = fn (Request $request) => $request->is('api/*');

        $exceptions->render(function (AuthenticationException $e, Request $request) use ($api) {
            if ($api($request)) {
                return response()->json(['message' => 'Tu sesión expiró. Inicia sesión de nuevo.'], 401);
            }
        });

        $exceptions->render(function (ThrottleRequestsException $e, Request $request) use ($api) {
            if ($api($request)) {
                return response()->json(
                    ['message' => 'Hiciste demasiados intentos. Espera un minuto e inténtalo de nuevo.'],
                    429,
                    $e->getHeaders(),
                );
            }
        });

        // abort_if(..., 403) sin mensaje: el registro pertenece a otro usuario.
        // abort() lanza un HttpException genérico, por eso se filtra por código.
        $exceptions->render(function (HttpException $e, Request $request) use ($api) {
            if ($api($request) && $e->getStatusCode() === 403) {
                return response()->json(['message' => 'No tienes permiso para realizar esta acción.'], 403);
            }
        });

        // Incluye los registros inexistentes del route model binding, cuyo
        // mensaje original expone el nombre interno del modelo.
        $exceptions->render(function (NotFoundHttpException $e, Request $request) use ($api) {
            if ($api($request)) {
                return response()->json(['message' => 'No se encontró el registro solicitado.'], 404);
            }
        });
    })->create();
