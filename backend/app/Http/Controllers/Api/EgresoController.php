<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\EjecutarEgresoRequest;
use App\Http\Requests\StoreEgresoRequest;
use App\Models\Aporte;
use App\Models\Egreso;
use App\Models\MesCerrado;
use App\Services\ArchivoService;
use App\Services\AuditoriaService;
use App\Services\NotificacionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class EgresoController extends Controller
{
    /**
     * Listado de egresos (FIN-06, FIN-07).
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('index', Egreso::class);

        $query = Egreso::with(['registrador', 'autorizador', 'ejecutor']);

        if ($request->has('estado') && in_array($request->estado, ['pendiente', 'autorizado', 'rechazado', 'ejecutado'])) {
            $query->where('estado', $request->estado);
        }

        $egresos = $query->orderBy('fecha', 'desc')->orderBy('id', 'desc')->get();

        return response()->json($egresos);
    }

    /**
     * Saldo institucional disponible (FIN-D5).
     * El saldo baja al ejecutar el egreso, no al autorizarlo.
     */
    public function saldo(Request $request): JsonResponse
    {
        $this->authorize('saldo', Egreso::class);

        $totalMesesCerrados = (float) MesCerrado::sum('total_impreso');

        // Aportes conciliados que no pertenezcan a un mes ya contabilizado en meses_cerrados
        $totalAportesSueltos = (float) Aporte::where('estado', 'conciliado')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('meses_cerrados')
                    ->whereColumn('meses_cerrados.mes', 'aportes.mes')
                    ->whereColumn('meses_cerrados.gestion', 'aportes.gestion');
            })
            ->sum('monto');

        $totalIngresos = round($totalMesesCerrados + $totalAportesSueltos, 2);

        $totalEgresosEjecutados = (float) Egreso::where('estado', 'ejecutado')->sum('monto_real');
        $totalEgresosAutorizados = (float) Egreso::where('estado', 'autorizado')->sum('monto');
        $saldoDisponible = round($totalIngresos - $totalEgresosEjecutados, 2);

        $egresosPendientesMonto = (float) Egreso::where('estado', 'pendiente')->sum('monto');
        $egresosPendientesCant = Egreso::where('estado', 'pendiente')->count();

        return response()->json([
            'total_ingresos' => $totalIngresos,
            'total_egresos_autorizados' => $totalEgresosAutorizados,
            'total_egresos_ejecutados' => round($totalEgresosEjecutados, 2),
            'saldo_disponible' => $saldoDisponible,
            'saldo_comprometido' => round($totalEgresosAutorizados, 2),
            'egresos_pendientes_monto' => $egresosPendientesMonto,
            'egresos_pendientes_cantidad' => $egresosPendientesCant,
        ]);
    }

    /**
     * Registro de solicitud de egreso (HU-20, CU-12).
     * Rol: Secretaría General o Secretaría de Hacienda.
     * Nace «Pendiente de autorización» y no afecta el saldo. Avisa a Presidente.
     */
    public function store(StoreEgresoRequest $request): JsonResponse
    {
        $this->authorize('create', Egreso::class);
        $user = $request->user();

        $fecha = $request->input('fecha', now()->toDateString()) ?: now()->toDateString();

        $egreso = Egreso::create([
            'fecha' => $fecha,
            'concepto' => $request->concepto,
            'justificacion' => $request->justificacion,
            'monto' => $request->monto,
            'estado' => 'pendiente',
            'registrado_por' => $user->id,
        ]);

        // Aviso en el portal para Presidente (IAvisar, SRV-02)
        NotificacionService::avisar(
            'Nueva solicitud de egreso pendiente',
            "Solicitud por Bs {$egreso->monto} (Concepto: {$egreso->concepto}).",
            null,
            'presidente',
            '/finanzas/egresos'
        );

        AuditoriaService::registrar(
            'Registro de solicitud de egreso',
            "Solicitud #{$egreso->id} por Bs {$egreso->monto} creada con estado Pendiente."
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
        $this->authorize('autorizar', $egreso);
        $user = $request->user();

        if ($egreso->estado !== 'pendiente') {
            return response()->json([
                'message' => 'Esta solicitud ya no se encuentra en estado pendiente.',
            ], 422);
        }

        $egreso->estado = 'autorizado';
        $egreso->autorizado_por = $user->id;
        $egreso->fecha_autorizacion = now();
        $egreso->save();

        // La autorización no descuenta el saldo; el descuento ocurre al ejecutar.
        NotificacionService::avisar(
            'Egreso autorizado, pendiente de ejecución',
            "El egreso #{$egreso->id} por Bs {$egreso->monto} ({$egreso->concepto}) fue autorizado y está pendiente de ejecución.",
            null,
            'secretario_hacienda',
            '/finanzas/egresos'
        );

        AuditoriaService::registrar(
            'Autorización de egreso',
            "Egreso #{$egreso->id} de Bs {$egreso->monto} ({$egreso->concepto}) autorizado por Presidente."
        );

        return response()->json([
            'message' => 'Solicitud de egreso autorizada. Queda pendiente de ejecución.',
            'egreso' => $egreso,
        ]);
    }

    /**
     * Ejecución de un egreso autorizado con comprobante y monto real.
     * Rol: Solo Secretaría de Hacienda.
     */
    public function ejecutar(EjecutarEgresoRequest $request, Egreso $egreso): JsonResponse
    {
        $this->authorize('ejecutar', $egreso);
        $user = $request->user();

        if ($egreso->estado !== 'autorizado') {
            return response()->json([
                'message' => 'Solo se pueden ejecutar egresos autorizados.',
            ], 422);
        }

        $montoReal = round((float) $request->monto_real, 2);
        $totalMesesCerrados = (float) MesCerrado::sum('total_impreso');
        $totalAportesSueltos = (float) Aporte::where('estado', 'conciliado')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('meses_cerrados')
                    ->whereColumn('meses_cerrados.mes', 'aportes.mes')
                    ->whereColumn('meses_cerrados.gestion', 'aportes.gestion');
            })
            ->sum('monto');
        $totalIngresos = round($totalMesesCerrados + $totalAportesSueltos, 2);
        $totalEgresosEjecutados = (float) Egreso::where('estado', 'ejecutado')->sum('monto_real');
        $saldoDisponible = round($totalIngresos - $totalEgresosEjecutados, 2);

        if ($montoReal > $saldoDisponible) {
            return response()->json([
                'message' => 'El monto real supera el saldo disponible.',
            ], 422);
        }

        $comprobantePath = ArchivoService::guardar(
            $request->file('comprobante_ejecucion'),
            'comprobantes_ejecucion_egresos',
            ['pdf', 'jpg', 'jpeg', 'png']
        );

        DB::transaction(function () use ($egreso, $request, $user, $montoReal, $comprobantePath): void {
            $egreso->monto_real = $montoReal;
            $egreso->justificativo_diferencia = $request->input('justificativo');
            $egreso->comprobante_ejecucion_path = $comprobantePath;
            $egreso->ejecutado_por = $user->id;
            $egreso->fecha_ejecucion = now();
            $egreso->estado = 'ejecutado';
            $egreso->save();
        });

        $egreso->refresh();

        if ($montoReal > (float) $egreso->monto) {
            NotificacionService::avisar(
                'Egreso ejecutado por un monto mayor al solicitado',
                "El egreso #{$egreso->id} ({$egreso->concepto}) se ejecutó por Bs {$montoReal}, superior al monto solicitado de Bs {$egreso->monto}. Justificativo: {$egreso->justificativo_diferencia}",
                null,
                'presidente',
                '/finanzas/egresos'
            );
        }

        NotificacionService::avisar(
            'Solicitud de egreso ejecutada',
            "La solicitud por Bs {$egreso->monto} ({$egreso->concepto}) fue ejecutada por Bs {$montoReal}.",
            $egreso->registrado_por,
            null,
            '/finanzas/egresos'
        );

        AuditoriaService::registrar(
            'Ejecución de egreso',
            "Egreso #{$egreso->id} ejecutado por Secretaría de Hacienda. Monto real: Bs {$montoReal}."
        );

        return response()->json([
            'message' => 'Egreso ejecutado correctamente.',
            'egreso' => $egreso,
        ]);
    }

    /**
     * Descarga protegida del comprobante de ejecución del egreso.
     */
    public function comprobanteEjecucion(Egreso $egreso): BinaryFileResponse|JsonResponse
    {
        $this->authorize('descargarComprobanteEjecucion', $egreso);

        return ArchivoService::respuestaArchivo(
            $egreso->comprobante_ejecucion_path,
            ['comprobantes_ejecucion_egresos'],
            ['pdf', 'jpg', 'jpeg', 'png'],
            'comprobante-ejecucion-egreso-'.$egreso->id,
            'El egreso no tiene un comprobante de ejecución adjunto.',
            'El comprobante de ejecución del egreso no se encuentra disponible en el servidor.'
        );
    }

    /**
     * Rechazo de egreso con motivo (HU-23, CU-13).
     * Rol: Solo Presidente.
     */
    public function rechazar(Request $request, Egreso $egreso): JsonResponse
    {
        $this->authorize('rechazar', $egreso);
        $user = $request->user();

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

        // Notificar a quien registró la solicitud
        NotificacionService::avisar(
            'Solicitud de egreso rechazada',
            "La solicitud por Bs {$egreso->monto} ({$egreso->concepto}) fue rechazada. Motivo: {$request->motivo_rechazo}",
            $egreso->registrado_por,
            null,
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
