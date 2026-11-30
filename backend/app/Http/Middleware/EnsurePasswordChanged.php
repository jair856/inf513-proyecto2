<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordChanged
{
    /**
     * Impide usar la API mientras la cuenta tenga pendiente el cambio de contraseña.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->must_change_password) {
            $permitidas = $request->is('api/auth/change-password')
                || $request->is('api/auth/logout')
                || $request->is('api/auth/me');

            if (! $permitidas) {
                return response()->json([
                    'message' => 'Debes cambiar tu contraseña antes de continuar.',
                    'code' => 'password_change_required',
                ], 403);
            }
        }

        return $next($request);
    }
}
