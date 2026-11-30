<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PageCounter;
use App\Models\PageVisit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VisitaController extends Controller
{
    /**
     * Lista blanca normativa de patrones de ruta del SPA.
     *
     * @var list<string>
     */
    public const WHITELIST = [
        '/',
        '/login',
        '/dashboard',
        '/usuarios',
        '/auditoria',
        '/padron',
        '/finanzas/planilla-daf',
        '/finanzas/egresos',
        '/mis-aportes',
        '/documentos',
        '/comunicacion/redaccion',
        '/comunicacion/pendientes',
        '/calendario',
        '/buzon',
        '/mi-buzon',
    ];

    /**
     * Registrar evento de visita a una vista y retornar el total acumulado.
     */
    public function registrar(Request $request): JsonResponse
    {
        $request->validate([
            'ruta' => ['required', 'string', 'max:150'],
        ]);

        $ruta = trim((string) $request->input('ruta'));

        // Normalizar ruta si viene con parámetros o sin slash inicial
        if (! str_starts_with($ruta, '/')) {
            $ruta = '/'.$ruta;
        }

        // Quitar trailing slash salvo si es la raíz '/'
        if ($ruta !== '/' && str_ends_with($ruta, '/')) {
            $ruta = rtrim($ruta, '/');
        }

        if (! in_array($ruta, self::WHITELIST, true)) {
            return response()->json([
                'message' => 'El patrón de ruta indicado no pertenece a las rutas monitoreadas.',
            ], 422);
        }

        $user = $request->user('sanctum');

        PageVisit::create([
            'ruta' => $ruta,
            'accion' => 'ver',
            'user_id' => $user?->id,
            'created_at' => now(),
        ]);

        $total = PageCounter::where('ruta', $ruta)->value('total');

        // Si por alguna razón el trigger no se ejecutó o es el primer registro
        if ($total === null) {
            $total = PageVisit::where('ruta', $ruta)->where('accion', 'ver')->count();
        }

        return response()->json([
            'ruta' => $ruta,
            'total' => (int) $total,
        ]);
    }
}
