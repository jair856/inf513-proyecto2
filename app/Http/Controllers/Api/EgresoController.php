<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEgresoRequest;
use App\Models\Aporte;
use App\Models\Egreso;
use App\Services\ArchivoService;
use App\Services\AuditoriaService;
use App\Services\NotificacionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EgresoController extends Controller
{
    /**
     * Listado de egresos (FIN-06, FIN-07).
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user->isPresidente() && !$user->isSecretarioGeneral() && !$user->isSecretarioHacienda()) {
            return response()->json(['message' => 'Acceso denegado: no puede consultar egresos.'], 403);
        }

        $query = Egreso::with(['registrador', 'autorizador']);

        if ($request->has('estado') && in_array($request->estado, ['pendiente', 'autorizado', 'rechazado'])) {
            $query->where('estado', $request->estado);
        }

        $egresos = $query->orderBy('fecha', 'desc')->orderBy('id', 'desc')->get();

        return response()->json($egresos);
    }

    /**
     * Saldo institucional disponible (FIN-D5).
     */
    public function saldo(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user->isPresidente() && !$user->isSecretarioGeneral() && !$user->isSecretarioHacienda()) {
            return response()->json(['message' => 'Acceso denegado: no puede consultar el saldo.'], 403);
        }

        $totalAportes = (float) Aporte::where('estado', 'conciliado')->sum('monto');
        $totalEgresosAutorizados = (float) Egreso::where('estado', 'autorizado')->sum('monto');
        $saldoDisponible = round($totalAportes - $totalEgresosAutorizados, 2);

        $egresosPendientesMonto = (float) Egreso::where('estado', 'pendiente')->sum('monto');
        $egresosPendientesCant = Egreso::where('estado', 'pendiente')->count();

        return response()->json([
            'total_ingresos' => $totalAportes,
            'total_egresos_autorizados' => $totalEgresosAutorizados,
            'saldo_disponible' => $saldoDisponible,
            'egresos_pendientes_monto' => $egresosPendientesMonto,
            'egresos_pendientes_cantidad' => $egresosPendientesCant,
        ]);
    }

    /**
     * Registro de solicitud de egreso (HU-20, CU-12).
     * Rol: Secretario/a de Hacienda.
     * Nace «Pendiente de autorización» y no afecta el saldo. Avisa a Presidente.
     */
    public function store(StoreEgresoRequest $request): JsonResponse
    {
        $user = $request->user();
        if (!$user->isSecretarioHacienda()) {
            return response()->json([
                'message' => 'Acceso denegado: solo Secretario/a de Hacienda puede registrar egresos.',
            ], 403);
        }

        // Guardar comprobante adjunto (SRV-03)
        $comprobantePath = ArchivoService::guardar(
            $request->file('comprobante'),
            'comprobantes_egresos',
            ['pdf', 'jpg', 'jpeg', 'png']
        );

        $egreso = Egreso::create([
            'fecha' => $request->fecha,
            'concepto' => $request->concepto,
            'monto' => $request->monto,
            'beneficiario' => $request->beneficiario,
            'comprobante_path' => $comprobantePath,
            'estado' => 'pendiente',
            'registrado_por' => $user->id,
        ]);

        // Aviso en el portal para Presidente (IAvisar, SRV-02)
        NotificacionService::avisar(
            'Nueva solicitud de egreso pendiente',
            "Solicitud por Bs {$egreso->monto} para {$egreso->beneficiario} (Concepto: {$egreso->concepto}).",
            null,
            'presidente',
            '/finanzas/egresos'
        );

        AuditoriaService::registrar(
            'Registro de solicitud de egreso',
            "Solicitud #{$egreso->id} por Bs {$egreso->monto} para {$egreso->beneficiario} creada con estado Pendiente."
        );

        return response()->json([
            'message' => 'Solicitud de egreso registrada y enviada a autorización de Presidente.',
            'egreso' => $egreso,
        ], 201);
    }

    /**
     * Autorización de egreso (HU-22, CU-13).
     * Rol: Solo Presidente.
     */
    public function autorizar(Request $request, Egreso $egreso): JsonResponse
    {
        $user = $request->user();
        if (!$user->isPresidente()) {
            return response()->json([
                'message' => 'Acceso denegado: solo Presidente puede autorizar solicitudes de egreso.',
            ], 403);
        }

        if ($egreso->estado !== 'pendiente') {
            return response()->json([
                'message' => 'Esta solicitud ya no se encuentra en estado pendiente.',
            ], 422);
        }

        $egreso->estado = 'autorizado';
        $egreso->autorizado_por = $user->id;
        $egreso->fecha_autorizacion = now();
        $egreso->save();

        AuditoriaService::registrar(
            'Autorización de egreso',
            "Egreso #{$egreso->id} de Bs {$egreso->monto} ({$egreso->concepto}) autorizado por Presidente."
        );

        return response()->json([
            'message' => 'Solicitud de egreso autorizada. El monto ha sido descontado del saldo institucional.',
            'egreso' => $egreso,
        ]);
    }

    /**
     * Rechazo de egreso con motivo (HU-23, CU-13).
     * Rol: Solo Presidente.
     */
    public function rechazar(Request $request, Egreso $egreso): JsonResponse
    {
        $user = $request->user();
        if (!$user->isPresidente()) {
            return response()->json([
                'message' => 'Acceso denegado: solo Presidente puede rechazar solicitudes de egreso.',
            ], 403);
        }

        if ($egreso->estado !== 'pendiente') {
            return response()->json([
                'message' => 'Esta solicitud ya no se encuentra en estado pendiente.',
            ], 422);
        }

        $request->validate([
            'motivo_rechazo' => 'required|string|min:5|max:500',
        ]);

        $egreso->estado = 'rechazado';
        $egreso->motivo_rechazo = $request->motivo_rechazo;
        $egreso->autorizado_por = $user->id;
        $egreso->fecha_autorizacion = now();
        $egreso->save();

        // Notificar al Secretario/a de Hacienda
        NotificacionService::avisar(
            'Solicitud de egreso rechazada',
            "La solicitud por Bs {$egreso->monto} ({$egreso->concepto}) fue rechazada. Motivo: {$request->motivo_rechazo}",
            $egreso->registrado_por,
            'secretario_hacienda',
            '/finanzas/egresos'
        );

        AuditoriaService::registrar(
            'Rechazo de egreso',
            "Egreso #{$egreso->id} rechazado por Presidente. Motivo: {$request->motivo_rechazo}"
        );

        return response()->json([
            'message' => 'Solicitud de egreso rechazada correctamente.',
            'egreso' => $egreso,
        ]);
    }
}

