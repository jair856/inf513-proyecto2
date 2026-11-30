<?php

namespace App\Http\Middleware;

use App\Models\PageVisit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RegistrarAccionVisita
{
    /**
     * Mapeo de prefijos API a patrones de ruta del SPA.
     *
     * @var array<string, string>
     */
    private const MAPA_RUTAS = [
        'api/docentes' => '/padron',
        'api/usuarios' => '/usuarios',
        'api/egresos' => '/finanzas/egresos',
        'api/finanzas/planilla-daf' => '/finanzas/planilla-daf',
        'api/documentos' => '/documentos',
        'api/avisos' => '/comunicacion/redaccion',
        'api/buzon' => '/buzon',
    ];

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Solo registrar acciones exitosas de mutación (POST, PUT, PATCH, DELETE)
        $metodo = strtoupper($request->method());
        if (! in_array($metodo, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            return $response;
        }

        $statusCode = $response->getStatusCode();
        if ($statusCode < 200 || $statusCode >= 300) {
            return $response;
        }

        try {
            $path = trim($request->path(), '/');

            // Excluir endpoints de auth y visitas
            if (str_starts_with($path, 'api/auth') || str_starts_with($path, 'api/visitas') || str_starts_with($path, 'api/push')) {
                return $response;
            }

            $rutaPatron = null;
            foreach (self::MAPA_RUTAS as $prefijo => $patron) {
                if (str_starts_with($path, $prefijo)) {
                    $rutaPatron = $patron;
                    break;
                }
            }

            if (! $rutaPatron) {
                return $response;
            }

            $accion = match ($metodo) {
                'POST' => str_contains($path, 'cambiar-estado') || str_contains($path, 'atender') ? 'actualizar' : 'crear',
                'PUT', 'PATCH' => 'actualizar',
                default => 'eliminar',
            };

            PageVisit::create([
                'ruta' => $rutaPatron,
                'accion' => $accion,
                'user_id' => $request->user()?->id,
                'created_at' => now(),
            ]);
        } catch (\Throwable) {
            // Silencioso para no interferir con la respuesta de negocio
        }

        return $response;
    }
}
