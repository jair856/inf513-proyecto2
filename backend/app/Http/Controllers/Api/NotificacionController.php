<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NotificacionPortal;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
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
            ->orderBy('leido', 'asc')
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->limit(20)
            ->get();

        $noLeidas = $this->consultaVisibles($user)
            ->where('leido', false)
            ->count();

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
     * Eliminar notificaciones ya consultadas (leídas) del usuario o su cargo activo.
     */
    public function eliminarLeidas(Request $request): JsonResponse
    {
        $user = $request->user();

        $eliminadas = $this->consultaVisibles($user)
            ->where('leido', true)
            ->delete();

        return response()->json([
            'message' => 'Notificaciones consultadas eliminadas.',
            'eliminadas' => $eliminadas,
        ]);
    }

    /**
     * Notificaciones propias y las dirigidas al cargo activo del usuario.
     *
     * @return Builder<NotificacionPortal>
     */
    private function consultaVisibles(User $user): Builder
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
