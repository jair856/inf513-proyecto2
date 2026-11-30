<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DeletePushSubscriptionRequest;
use App\Http\Requests\StorePushSubscriptionRequest;
use App\Http\Requests\TestPushSubscriptionRequest;
use App\Models\PushSubscription;
use App\Services\WebPushService;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PushSubscriptionController extends Controller
{
    /**
     * Devuelve la clave pública VAPID y los dispositivos registrados del usuario.
     */
    public function config(Request $request): JsonResponse
    {
        $this->authorize('viewConfig', PushSubscription::class);

        try {
            $dispositivos = $request->user()
                ->pushSubscriptions()
                ->latest('updated_at')
                ->get([
                    'id',
                    'dispositivo_tipo',
                    'dispositivo_nombre',
                    'ultimo_envio_at',
                    'created_at',
                    'updated_at',
                ]);
        } catch (QueryException) {
            return response()->json([
                'enabled' => false,
                'public_key' => null,
                'dispositivos_count' => 0,
                'dispositivos' => [],
                'migration_pending' => true,
            ]);
        }

        return response()->json([
            'enabled' => WebPushService::isConfigured(),
            'public_key' => WebPushService::publicKey(),
            'dispositivos_count' => $dispositivos->count(),
            'dispositivos' => $dispositivos,
        ]);
    }

    /**
     * Guarda o actualiza la suscripción Web Push del dispositivo actual.
     */
    public function store(StorePushSubscriptionRequest $request): JsonResponse
    {
        $subscription = WebPushService::upsertSubscription(
            $request->user(),
            $request->validated()
        );

        return response()->json([
            'message' => 'Notificaciones activadas en este dispositivo.',
            'subscription' => $subscription->only([
                'id',
                'dispositivo_tipo',
                'dispositivo_nombre',
                'created_at',
                'updated_at',
            ]),
        ], 201);
    }

    /**
     * Desactiva la suscripción Web Push del dispositivo actual.
     */
    public function destroy(DeletePushSubscriptionRequest $request): JsonResponse
    {
        $eliminadas = WebPushService::deleteForUserEndpoint(
            $request->user(),
            (string) $request->validated('endpoint')
        );

        return response()->json([
            'message' => $eliminadas > 0
                ? 'Notificaciones desactivadas en este dispositivo.'
                : 'El dispositivo no estaba suscrito.',
            'deleted' => $eliminadas,
        ]);
    }

    /**
     * Envía una notificación push de prueba al dispositivo actual o a todos los dispositivos del usuario.
     */
    public function test(TestPushSubscriptionRequest $request): JsonResponse
    {
        if (! WebPushService::isConfigured()) {
            return response()->json([
                'message' => 'El servidor no tiene configuradas las claves VAPID para Web Push.',
            ], 422);
        }

        $resultado = WebPushService::sendTestNotification(
            $request->user(),
            $request->validated('endpoint')
        );

        if ($resultado['total'] === 0) {
            return response()->json([
                'message' => 'Este dispositivo aún no está suscrito a notificaciones push.',
                'resultado' => $resultado,
            ], 422);
        }

        if ($resultado['sent'] === 0) {
            return response()->json([
                'message' => 'No se pudo entregar la notificación al servicio push del navegador.',
                'resultado' => $resultado,
            ], 422);
        }

        return response()->json([
            'message' => 'Notificación de prueba enviada. Revisa tu celular o escritorio.',
            'resultado' => $resultado,
        ]);
    }
}
