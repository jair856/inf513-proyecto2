<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NotificacionPortal;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificacionController extends Controller
{
    /**
     * Listar notificaciones del portal dirigidas al usuario actual.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        // Visibilidad y lectura: propias y las dirigidas al cargo activo.
        $notificaciones = $this->consultaVisibles($user)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        $noLeidas = $notificaciones->where('leido', false)->count();

        return response()->json([
            'notificaciones' => $notificaciones,
            'no_leidas' => $noLeidas,
        ]);
    }

    /**
     * Marcar notificación como leída.
     */
    public function marcarLeida(Request $request, NotificacionPortal $notificacion): JsonResponse
    {
        $this->authorize('marcarLeida', $notificacion);

        $notificacion->leido = true;
        $notificacion->save();

        return response()->json(['message' => 'Notificación marcada como leída.']);
    }

    /**
     * Marcar todas como leídas.
     */
    public function marcarTodasLeidas(Request $request): JsonResponse
    {
        $user = $request->user();

        $this->consultaVisibles($user)
            ->where('leido', false)
            ->update(['leido' => true]);

        return response()->json(['message' => 'Todas las notificaciones fueron marcadas como leídas.']);
    }

    /**
     * Notificaciones propias y las dirigidas al cargo activo del usuario.
     */
    private function consultaVisibles(User $user)
    {
        return NotificacionPortal::where(function ($query) use ($user) {
            $query->where('user_id', $user->id)
                ->orWhere(function ($query) use ($user) {
                    $query->whereNotNull('cargo_destino')
                        ->where('cargo_destino', $user->active_cargo);
                });
        });
    }
}

