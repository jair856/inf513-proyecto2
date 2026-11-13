<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAvisoRequest;
use App\Models\Aviso;
use App\Services\AuditoriaService;
use App\Services\NotificacionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AvisoController extends Controller
{
    /**
     * Listado general de avisos según el rol.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Aviso::with(['redactor', 'aprobador']);

        if (!$user || $user->isDocenteAfiliado() || $user->isSecretarioHacienda()) {
            $query->where('estado', 'publicado');
        } elseif ($user->isSecretarioGeneral()) {
            // S. General ve sus borradores, devueltos, pendientes y publicados
            $query->whereIn('estado', ['borrador', 'pendiente_aprobacion', 'devuelto', 'publicado']);
        }

        if ($request->has('tipo') && in_array($request->tipo, ['comunicado', 'convocatoria', 'actividad', 'aviso'])) {
            $query->where('tipo', $request->tipo);
        }

        $avisos = $query->orderBy('created_at', 'desc')->get();

        return response()->json($avisos);
    }

    /**
     * Avisos pendientes de aprobación (HU-44, CU-19).
     * Rol: Solo Presidente.
     */
    public function pendientes(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user->isPresidente()) {
            return response()->json(['message' => 'Acceso denegado.'], 403);
        }

        $pendientes = Aviso::with('redactor')
            ->where('estado', 'pendiente_aprobacion')
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json($pendientes);
    }

    /**
     * Redacción de comunicado o convocatoria (HU-38, HU-39, CU-18).
     * Rol: Secretario/a General o Presidente.
     */
    public function store(StoreAvisoRequest $request): JsonResponse
    {
        $user = $request->user();
        if (!$user->isSecretarioGeneral()) {
            return response()->json([
                'message' => 'Acceso denegado: solo Secretario/a General puede redactar avisos.',
            ], 403);
        }

        $estado = $request->guardar_como_borrador ? 'borrador' : 'pendiente_aprobacion';

        $aviso = Aviso::create([
            'tipo' => $request->tipo,
            'titulo' => $request->titulo,
            'contenido' => $request->contenido,
            'fecha_evento' => $request->fecha_evento,
            'hora_evento' => $request->hora_evento,
            'lugar_evento' => $request->lugar_evento,
            'orden_del_dia' => $request->orden_del_dia,
            'estado' => $estado,
            'redactado_por' => $user->id,
        ]);

        if ($estado === 'pendiente_aprobacion') {
            NotificacionService::avisar(
                'Nuevo aviso pendiente de aprobación',
                "El aviso '{$aviso->titulo}' ({$aviso->tipo}) espera su revisión y aprobación.",
                null,
                'presidente',
                '/comunicacion/pendientes'
            );
        }

        AuditoriaService::registrar(
            'Redacción de aviso',
            "Aviso #{$aviso->id} ({$aviso->tipo}: '{$aviso->titulo}') guardado con estado {$estado}."
        );

        return response()->json([
            'message' => $estado === 'borrador' ? 'Borrador guardado.' : 'Aviso enviado para aprobación de Presidente.',
            'aviso' => $aviso,
        ], 201);
    }

    /**
     * Actualizar aviso (para ajustar avisos devueltos con observaciones).
     */
    public function update(Request $request, Aviso $aviso): JsonResponse
    {
        $user = $request->user();
        if (!$user->isSecretarioGeneral()) {
            return response()->json([
                'message' => 'Acceso denegado: solo Secretario/a General puede editar avisos.',
            ], 403);
        }

        if ((int) $aviso->redactado_por !== (int) $user->id) {
            return response()->json([
                'message' => 'Acceso denegado: solo el autor puede editar este aviso.',
            ], 403);
        }

        if (!in_array($aviso->estado, ['borrador', 'devuelto'], true)) {
            return response()->json([
                'message' => 'Solo se pueden editar avisos en estado borrador o devuelto.',
            ], 422);
        }

        $request->validate([
            'titulo' => 'required|string|max:200',
            'contenido' => 'required|string',
            'fecha_evento' => 'nullable|date',
            'hora_evento' => 'nullable|string|max:30',
            'lugar_evento' => 'nullable|string|max:150',
            'orden_del_dia' => 'nullable|string',
            'enviar_aprobacion' => 'nullable|boolean',
        ]);

        $aviso->titulo = $request->titulo;
        $aviso->contenido = $request->contenido;
        $aviso->fecha_evento = $request->fecha_evento ?? $aviso->fecha_evento;
        $aviso->hora_evento = $request->hora_evento ?? $aviso->hora_evento;
        $aviso->lugar_evento = $request->lugar_evento ?? $aviso->lugar_evento;
        $aviso->orden_del_dia = $request->orden_del_dia ?? $aviso->orden_del_dia;

        if ($request->enviar_aprobacion) {
            $aviso->estado = 'pendiente_aprobacion';
            $aviso->observacion = null; // Se limpió tras corregir

            NotificacionService::avisar(
                'Aviso corregido enviado a aprobación',
                "El aviso '{$aviso->titulo}' ha sido corregido y re-enviado a revisión.",
                null,
                'presidente',
                '/comunicacion/pendientes'
            );
        }

        $aviso->save();

        return response()->json([
            'message' => 'Aviso actualizado correctamente.',
            'aviso' => $aviso,
        ]);
    }

    /**
     * Aprobación y publicación de aviso (HU-44, CU-19).
     * Rol: Solo Presidente.
     */
    public function aprobar(Request $request, Aviso $aviso): JsonResponse
    {
        $user = $request->user();
        if (!$user->isPresidente()) {
            return response()->json(['message' => 'Acceso denegado: solo Presidente puede aprobar avisos.'], 403);
        }

        if ($aviso->estado !== 'pendiente_aprobacion') {
            return response()->json([
                'message' => 'Solo se pueden aprobar avisos pendientes de aprobación.',
            ], 422);
        }

        $aviso->estado = 'publicado';
        $aviso->aprobado_por = $user->id;
        $aviso->fecha_publicacion = now();
        $aviso->save();

        AuditoriaService::registrar(
            'Aprobación de aviso',
            "Aviso #{$aviso->id} ('{$aviso->titulo}') aprobado y publicado oficialmente."
        );

        return response()->json([
            'message' => 'El aviso ha sido aprobado y publicado satisfactoriamente.',
            'aviso' => $aviso,
        ]);
    }

    /**
     * Devolución de aviso con observaciones (HU-45, CU-19).
     * Rol: Solo Presidente.
     */
    public function devolver(Request $request, Aviso $aviso): JsonResponse
    {
        $user = $request->user();
        if (!$user->isPresidente()) {
            return response()->json(['message' => 'Acceso denegado: solo Presidente puede devolver avisos.'], 403);
        }

        if ($aviso->estado !== 'pendiente_aprobacion') {
            return response()->json([
                'message' => 'Solo se pueden devolver avisos pendientes de aprobación.',
            ], 422);
        }

        $request->validate([
            'observacion' => 'required|string|min:5|max:500',
        ]);

        $aviso->estado = 'devuelto';
        $aviso->observacion = $request->observacion;
        $aviso->aprobado_por = $user->id;
        $aviso->save();

        // Avisar a Secretario/a General
        NotificacionService::avisar(
            'Aviso devuelto con observaciones',
            "El aviso '{$aviso->titulo}' fue devuelto por Presidente. Observación: {$request->observacion}",
            $aviso->redactado_por,
            'secretario_general',
            '/comunicacion/redaccion'
        );

        AuditoriaService::registrar(
            'Devolución de aviso',
            "Aviso #{$aviso->id} devuelto con observación: '{$request->observacion}'."
        );

        return response()->json([
            'message' => 'Aviso devuelto con observaciones a Secretaría General.',
            'aviso' => $aviso,
        ]);
    }

    /**
     * Calendario institucional: convocatorias, actividades y comunicados oficiales.
     * Muestra todas las convocatorias, actividades y avisos redactados por la secretaría y aprobados por el presidente.
     */
    public function calendario(Request $request): JsonResponse
    {
        $year = (int) $request->input('year', now()->year);
        $month = (int) $request->input('month', now()->month);

        $eventos = Aviso::with([
            'redactor:id,name,cargo',
            'aprobador:id,name,cargo',
        ])
            ->where('estado', 'publicado')
            ->where(function ($query) use ($year, $month) {
                // Caso 1: Tiene fecha_evento programada en este mes y año
                $query->where(function ($q) use ($year, $month) {
                    $q->whereNotNull('fecha_evento')
                        ->whereYear('fecha_evento', $year)
                        ->whereMonth('fecha_evento', $month);
                })
                // Caso 2: Sin fecha_evento fija, se ubica por su fecha_publicacion o created_at
                ->orWhere(function ($q) use ($year, $month) {
                    $q->whereNull('fecha_evento')
                        ->where(function ($sub) use ($year, $month) {
                            $sub->where(function ($p) use ($year, $month) {
                                $p->whereNotNull('fecha_publicacion')
                                    ->whereYear('fecha_publicacion', $year)
                                    ->whereMonth('fecha_publicacion', $month);
                            })->orWhere(function ($c) use ($year, $month) {
                                $c->whereNull('fecha_publicacion')
                                    ->whereYear('created_at', $year)
                                    ->whereMonth('created_at', $month);
                            });
                        });
                });
            })
            ->orderByRaw('COALESCE(fecha_evento, fecha_publicacion, created_at) ASC')
            ->get();

        return response()->json([
            'year' => $year,
            'month' => $month,
            'convocatorias' => $eventos, // Retrocompatible con el frontend
            'items' => $eventos,
            'total' => $eventos->count(),
        ]);
    }
}

