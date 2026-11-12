<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NotificacionPortal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificacionController extends Controller
{
    /**
     * Listar notificaciones del portal para el usuario actual o su cargo.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $notificaciones = NotificacionPortal::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
              ->orWhere('cargo_destino', $user->cargo);
        })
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

        NotificacionPortal::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
              ->orWhere('cargo_destino', $user->cargo);
        })
        ->where('leido', false)
        ->update(['leido' => true]);

        return response()->json(['message' => 'Todas las notificaciones fueron marcadas como leídas.']);
    }
}

