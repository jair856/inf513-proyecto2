<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AtenderMensajeBuzonRequest;
use App\Http\Requests\StoreMensajeBuzonRequest;
use App\Models\MensajeBuzon;
use App\Models\NotificacionPortal;
use App\Models\User;
use App\Services\AuditoriaService;
use App\Services\NotificacionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MensajeBuzonController extends Controller
{
    /**
     * Mensajes propios del docente autenticado.
     */
    public function mios(Request $request): JsonResponse
    {
        $this->authorize('viewOwn', MensajeBuzon::class);

        $mensajes = MensajeBuzon::query()
            ->where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn (MensajeBuzon $mensaje) => $this->datos($mensaje));

        return response()->json(['mensajes' => $mensajes]);
    }

    /**
     * Envío de una sugerencia, reclamo o felicitación al buzón.
     */
    public function store(StoreMensajeBuzonRequest $request): JsonResponse
    {
        $this->authorize('create', MensajeBuzon::class);

        $mensaje = MensajeBuzon::create([
            'user_id' => $request->user()->id,
            'tipo' => $request->tipo,
            'asunto' => $request->asunto,
            'mensaje' => $request->mensaje,
            'estado' => 'pendiente',
        ]);

        $directivos = User::query()
            ->where('id', '!=', $request->user()->id)
            ->where('is_active', true)
            ->whereIn('cargo', ['presidente', 'secretario_general', 'secretario_hacienda'])
            ->get();

        foreach ($directivos as $directivo) {
            NotificacionService::avisar(
                'Nuevo mensaje en el buzón',
                "Se recibió un mensaje de tipo {$mensaje->tipo} con asunto: {$mensaje->asunto}.",
                $directivo->id,
                null,
                '/buzon?mensaje='.$mensaje->id
            );
        }

        AuditoriaService::registrar(
            'Registro de mensaje en buzón',
            "Mensaje #{$mensaje->id} ({$mensaje->tipo}: '{$mensaje->asunto}') registrado con estado pendiente."
        );

        return response()->json([
            'message' => 'Mensaje enviado. La directiva lo revisará.',
            'mensaje' => $this->datos($mensaje),
        ], 201);
    }

    /**
     * Listado del buzón para la directiva, con filtros opcionales.
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', MensajeBuzon::class);

        $query = MensajeBuzon::with('autor:id,name', 'respondedor:id,name');

        if ($request->filled('estado') && in_array($request->estado, ['pendiente', 'en_proceso', 'resuelto'], true)) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('tipo') && in_array($request->tipo, ['sugerencia', 'reclamo', 'felicitacion'], true)) {
            $query->where('tipo', $request->tipo);
        }

        $mensajes = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(200)
            ->get()
            ->map(fn (MensajeBuzon $mensaje) => $this->datos($mensaje, true));

        return response()->json(['mensajes' => $mensajes]);
    }

    /**
     * Registro de la respuesta de la directiva a un mensaje del buzón.
     */
    public function atender(AtenderMensajeBuzonRequest $request, MensajeBuzon $mensajeBuzon): JsonResponse
    {
        $this->authorize('atender', $mensajeBuzon);

        if ($mensajeBuzon->estado === 'resuelto' || filled($mensajeBuzon->respuesta)) {
            return response()->json([
                'message' => 'Este mensaje ya fue respondido por la directiva y no admite otra respuesta.',
            ], 422);
        }

        $mensajeBuzon->estado = $request->estado;
        $mensajeBuzon->respuesta = $request->respuesta;
        $mensajeBuzon->fecha_estimada = $request->fecha_estimada;
        $mensajeBuzon->respondido_por = $request->user()->id;
        $mensajeBuzon->fecha_respuesta = now();
        $mensajeBuzon->save();

        NotificacionPortal::query()
            ->where('enlace', '/buzon?mensaje='.$mensajeBuzon->id)
            ->where('titulo', 'Nuevo mensaje en el buzón')
            ->delete();

        $estadoLegible = str_replace('_', ' ', $mensajeBuzon->estado);

        AuditoriaService::registrar(
            'Respuesta a mensaje en buzón',
            "Mensaje #{$mensajeBuzon->id} respondido con estado {$estadoLegible}."
        );

        NotificacionService::avisar(
            'Respuesta a su mensaje del buzón',
            "Su mensaje '{$mensajeBuzon->asunto}' cambió al estado {$estadoLegible}.",
            $mensajeBuzon->user_id,
            null,
            '/mi-buzon'
        );

        $mensajeBuzon->load('autor:id,name', 'respondedor:id,name');

        return response()->json([
            'message' => 'Respuesta registrada.',
            'mensaje' => $this->datos($mensajeBuzon, true),
        ]);
    }

    /**
     * Campos públicos del mensaje. Nunca expone credenciales del autor.
     *
     * @return array<string, mixed>
     */
    private function datos(MensajeBuzon $mensaje, bool $conRelaciones = false): array
    {
        $datos = [
            'id' => $mensaje->id,
            'tipo' => $mensaje->tipo,
            'asunto' => $mensaje->asunto,
            'mensaje' => $mensaje->mensaje,
            'estado' => $mensaje->estado,
            'respuesta' => $mensaje->respuesta,
            'fecha_estimada' => $mensaje->fecha_estimada?->format('Y-m-d'),
            'fecha_respuesta' => $mensaje->fecha_respuesta?->toIso8601String(),
            'created_at' => $mensaje->created_at?->toIso8601String(),
        ];

        if ($conRelaciones) {
            $datos['autor'] = $mensaje->autor
                ? ['id' => $mensaje->autor->id, 'name' => $mensaje->autor->name]
                : null;
            $datos['respondedor'] = $mensaje->respondedor
                ? ['id' => $mensaje->respondedor->id, 'name' => $mensaje->respondedor->name]
                : null;
        }

        return $datos;
    }
}
