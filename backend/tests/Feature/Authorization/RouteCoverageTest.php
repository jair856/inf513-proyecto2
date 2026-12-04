<?php

use Illuminate\Support\Facades\Route;
use Tests\Support\AuthorizationRouteMatrix;

it('cubre todas las rutas API protegidas y rechaza entradas obsoletas en la matriz', function (): void {
    $protectedRoutes = [];
    $publicRoutes = [];

    foreach (Route::getRoutes() as $route) {
        $uri = trim($route->uri(), '/');
        if (! str_starts_with($uri, 'api/')) {
            continue;
        }

        $middleware = $route->gatherMiddleware();
        $protected = collect($middleware)->contains(fn (string $name): bool => $name === 'auth:sanctum'
            || str_ends_with($name, 'Authenticate:sanctum')
        );

        foreach ($route->methods() as $method) {
            // Laravel reports HEAD alongside GET; the matrix records the API's GET verb.
            if ($method === 'HEAD' && in_array('GET', $route->methods(), true)) {
                continue;
            }

            $signature = strtoupper($method).' '.$uri;
            if ($protected) {
                $protectedRoutes[$signature] = true;
            } else {
                $publicRoutes[$signature] = true;
            }
        }
    }

    $matrixRoutes = [];
    foreach (AuthorizationRouteMatrix::entries() as $entry) {
        $matrixRoutes[strtoupper($entry['method']).' '.trim($entry['uri'], '/')] = true;
    }

    // Login, visitas y búsqueda pública son intencionalmente públicos
    $publicApiExceptions = [
        'POST api/auth/login' => 'El cliente debe poder iniciar sesión antes de tener un token Sanctum.',
        'POST api/visitas' => 'El contador de visitas registra accesos públicos al portal y login.',
        'GET api/publico/buscar' => 'Búsqueda pública de documentos y avisos oficiales para el portal.',
        'GET api/publico/portada' => 'Información institucional pública de portada (avisos publicados y presidencia).',
    ];

    $missing = array_diff_key($protectedRoutes, $matrixRoutes);
    $stale = array_diff_key($matrixRoutes, $protectedRoutes);
    $unlistedPublic = array_diff_key($publicRoutes, $publicApiExceptions);
    $stalePublicExceptions = array_diff_key($publicApiExceptions, $publicRoutes);

    $failures = [];
    if ($missing !== []) {
        $failures[] = "Rutas protegidas sin entrada en la matriz:\n- ".implode("\n- ", array_keys($missing));
    }
    if ($stale !== []) {
        $failures[] = "Entradas de la matriz inexistentes o ya no protegidas:\n- ".implode("\n- ", array_keys($stale));
    }
    if ($unlistedPublic !== []) {
        $failures[] = "Rutas API públicas sin excepción explícita:\n- ".implode("\n- ", array_keys($unlistedPublic));
    }
    if ($stalePublicExceptions !== []) {
        $failures[] = "Excepciones públicas que ya no corresponden a una ruta pública:\n- ".implode("\n- ", array_keys($stalePublicExceptions));
    }

    expect($failures)->toBe([], implode("\n\n", $failures));
});
