<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarPermisoActivo
{
    /**
     * Verifica que el rol activo del usuario autenticado posea al menos uno de los permisos requeridos.
     */
    public function handle(Request $request, Closure $next, string ...$permisos): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => __('Unauthenticated.')], 401);
        }

        foreach ($permisos as $permiso) {
            if ($user->tienePermisoActivo($permiso)) {
                return $next($request);
            }
        }

        return response()->json([
            'message' => 'Acceso denegado: no tiene permiso para realizar esta acción.',
        ], 403);
    }
}
