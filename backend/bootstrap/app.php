<?php

use App\Http\Middleware\EnsurePasswordChanged;
use App\Http\Middleware\RegistrarAccionVisita;
use App\Http\Middleware\VerificarPermisoActivo;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        $middleware->api(append: [
            RegistrarAccionVisita::class,
        ]);

        $middleware->alias([
            'password.changed' => EnsurePasswordChanged::class,
            'permiso' => VerificarPermisoActivo::class,
        ]);

        $middleware->redirectGuestsTo(
            fn (Request $request) => $request->is('api/*') ? null : route('login'),
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (AuthenticationException $exception, Request $request) {
            if ($request->is('api/*')) {
                return response()->json(['message' => __('Unauthenticated.')], 401);
            }
        });

        $exceptions->render(function (AccessDeniedHttpException $exception, Request $request) {
            if ($request->is('api/*')) {
                $mensaje = $exception->getMessage();

                if ($mensaje === '' || $mensaje === 'This action is unauthorized.') {
                    $mensaje = 'Acceso denegado.';
                }

                return response()->json(['message' => $mensaje], 403);
            }
        });

        $exceptions->render(function (NotFoundHttpException $exception, Request $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            $previous = $exception->getPrevious();
            $rutaInexistente = $previous instanceof ModelNotFoundException
                || str_starts_with($exception->getMessage(), 'The route ');

            return $rutaInexistente
                ? response()->json(['message' => 'Recurso no encontrado.'], 404)
                : null;
        });

        $exceptions->render(function (MethodNotAllowedHttpException $exception, Request $request) {
            if ($request->is('api/*')) {
                return response()->json(
                    ['message' => 'Método no permitido.'],
                    405,
                    $exception->getHeaders(),
                );
            }
        });

        $exceptions->render(function (ThrottleRequestsException $exception, Request $request) {
            if ($request->is('api/*')) {
                return response()->json(
                    ['message' => 'Demasiadas solicitudes. Intenta nuevamente en unos minutos.'],
                    429,
                    $exception->getHeaders(),
                );
            }
        });

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
