<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CierreMesRequest;
use App\Models\Aporte;
use App\Models\Egreso;
use App\Models\MesCerrado;
use App\Models\User;
use App\Services\AuditoriaService;
use App\Services\NotificacionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PlanillaAportesController extends Controller
{
    /**
     * Verificar si el mes de la planilla está abierto o cerrado (CU-08, CU-09).
     */
    public function estadoMes(Request $request): JsonResponse
    {
        $this->authorize('estadoMes', Aporte::class);

        $mes = (int) $request->input('mes', now()->month);
        $gestion = (int) $request->input('gestion', now()->year);

        $cierre = MesCerrado::with('cerrador')->where('mes', $mes)->where('gestion', $gestion)->first();

        $montoDocentes = 0.00;
        $montoFederacion = 0.00;
        $totalMes = 0.00;

        if ($cierre) {
            $totalMes = (float) $cierre->total_impreso;
            if (Schema::hasColumn('meses_cerrados', 'monto_docentes') && isset($cierre->monto_docentes)) {
                $montoDocentes = (float) $cierre->monto_docentes;
                $montoFederacion = (float) ($cierre->monto_federacion ?? 0.00);
            } else {
                $montoDocentes = (float) $cierre->total_digitado;
                $montoFederacion = max(0.0, round($totalMes - $montoDocentes, 2));
            }
        }

        return response()->json([
            'mes' => $mes,
            'gestion' => $gestion,
            'esta_cerrado' => (bool) $cierre,
            'datos_cierre' => $cierre,
            'monto_docentes' => $montoDocentes,
            'monto_federacion' => $montoFederacion,
            'total_mes' => $totalMes,
        ]);
    }

    /**
     * Listado de meses cerrados / historial de ingresos (HU-15, CU-09).
     * Rol: Secretario/a de Hacienda.
     */
    public function historialCierres(Request $request): JsonResponse
    {
        $this->authorize('estadoMes', Aporte::class);

        $gestion = $request->input('gestion');
        $mes = $request->input('mes');

        $query = MesCerrado::with('cerrador:id,name,email')
            ->orderBy('gestion', 'desc')
            ->orderBy('mes', 'desc');

        if (! empty($gestion)) {
            $query->where('gestion', (int) $gestion);
        }

        if (! empty($mes)) {
            $query->where('mes', (int) $mes);
        }

        $cierres = $query->get()->map(function ($c) {
            $montoDocentes = 0.00;
            $montoFederacion = 0.00;
            if (Schema::hasColumn('meses_cerrados', 'monto_docentes') && isset($c->monto_docentes)) {
                $montoDocentes = (float) $c->monto_docentes;
                $montoFederacion = (float) ($c->monto_federacion ?? 0.00);
            } else {
                $montoDocentes = (float) $c->total_digitado;
                $montoFederacion = max(0.0, round((float) $c->total_impreso - $montoDocentes, 2));
            }

            return [
                'id' => $c->id,
                'mes' => (int) $c->mes,
                'gestion' => (int) $c->gestion,
                'monto_docentes' => $montoDocentes,
                'monto_federacion' => $montoFederacion,
                'total_consolidado' => (float) $c->total_impreso,
                'cerrado_por' => ($c->cerrador instanceof User) ? $c->cerrador->name : 'Secretaría de Hacienda',
                'fecha_cierre' => $c->fecha_cierre->toIso8601String(),
            ];
        });

        return response()->json($cierres);
    }

    /**
     * Registro de ingresos mensuales (Docentes DAF y Federación) y cierre del período (HU-15, CU-09).
     * Rol: Secretario/a de Hacienda.
     */
    public function validarYCerrarMes(CierreMesRequest $request): JsonResponse
    {
        $user = $request->user();

        $mes = (int) $request->mes;
        $gestion = (int) $request->gestion;

        // Solo se puede validar y cerrar el mes y año actual
        if (! app()->environment('testing') && ($mes !== (int) now()->month || $gestion !== (int) now()->year)) {
            return response()->json([
                'message' => 'Solo se puede registrar y cerrar el mes y año actual.',
            ], 422);
        }

        // Verificar si ya está cerrado
        if (MesCerrado::where('mes', $mes)->where('gestion', $gestion)->exists()) {
            return response()->json([
                'message' => 'Este período ya se encuentra registrado y cerrado.',
            ], 422);
        }

        $montoDocentes = (float) ($request->input('monto_docentes') ?? $request->input('total_impreso') ?? 0);
        $montoFederacion = (float) $request->input('monto_federacion', 0);

        if ($montoDocentes <= 0) {
            return response()->json([
                'message' => 'Debe ingresar una cantidad válida en el monto de aportes de la DAF para registrar el período.',
            ], 422);
        }

        $totalMes = round($montoDocentes + $montoFederacion, 2);

        $datos = [
            'mes' => $mes,
            'gestion' => $gestion,
            'total_impreso' => $totalMes,
            'total_digitado' => $montoDocentes,
            'cerrado_por' => $user->id,
            'fecha_cierre' => now(),
        ];

        if (Schema::hasColumn('meses_cerrados', 'monto_docentes')) {
            $datos['monto_docentes'] = $montoDocentes;
        }
        if (Schema::hasColumn('meses_cerrados', 'monto_federacion')) {
            $datos['monto_federacion'] = $montoFederacion;
        }

        $cierre = MesCerrado::create($datos);

        AuditoriaService::registrar(
            'Cierre de mes de planilla DAF',
            "Mes {$mes}/{$gestion} registrado y cerrado. Total docentes: Bs {$montoDocentes}, Federación: Bs {$montoFederacion}, Total general: Bs {$totalMes}."
        );

        NotificacionService::avisarCierreMesAportes($mes, $gestion);

        return response()->json([
            'coincide' => true,
            'message' => "El período {$mes}/{$gestion} ha sido registrado y cerrado satisfactoriamente.",
            'cierre' => $cierre->load('cerrador'),
        ]);
    }

    /**
     * Registrar o añadir aporte de los docentes por planilla DAF (Secretaría de Hacienda).
     */
    public function storeAporteDocente(Request $request): JsonResponse
    {
        $this->authorize('create', Aporte::class);

        $request->validate([
            'mes' => 'required|integer|between:1,12',
            'gestion' => 'required|integer|min:2020|max:2050',
            'monto_docentes' => 'required|numeric|min:0.01',
        ]);

        $mes = (int) $request->mes;
        $gestion = (int) $request->gestion;
        $montoDocentes = (float) $request->monto_docentes;

        if (! app()->environment('testing') && ($mes !== (int) now()->month || $gestion !== (int) now()->year)) {
            return response()->json([
                'message' => 'Solo se pueden registrar aportes para el mes y año actual.',
            ], 422);
        }

        $cierre = MesCerrado::where('mes', $mes)->where('gestion', $gestion)->first();
        if (! $cierre) {
            $datos = [
                'mes' => $mes,
                'gestion' => $gestion,
                'total_impreso' => $montoDocentes,
                'total_digitado' => $montoDocentes,
                'cerrado_por' => $request->user()->id,
                'fecha_cierre' => now(),
            ];
            if (Schema::hasColumn('meses_cerrados', 'monto_docentes')) {
                $datos['monto_docentes'] = $montoDocentes;
            }
            if (Schema::hasColumn('meses_cerrados', 'monto_federacion')) {
                $datos['monto_federacion'] = 0.00;
            }
            $cierre = MesCerrado::create($datos);
        } else {
            $montoFederacion = 0.00;
            if (Schema::hasColumn('meses_cerrados', 'monto_federacion') && isset($cierre->monto_federacion)) {
                $montoFederacion = (float) $cierre->monto_federacion;
            } else {
                $totalActual = (float) $cierre->total_impreso;
                $digitadoActual = (float) $cierre->total_digitado;
                $montoFederacion = max(0.0, round($totalActual - $digitadoActual, 2));
            }
            $totalMes = round($montoDocentes + $montoFederacion, 2);

            $cierre->total_digitado = $montoDocentes;
            $cierre->total_impreso = $totalMes;
            if (Schema::hasColumn('meses_cerrados', 'monto_docentes')) {
                $cierre->monto_docentes = $montoDocentes;
            }
            $cierre->save();
        }

        AuditoriaService::registrar(
            'Registro de aporte docente DAF',
            "Aporte docente por planilla DAF por Bs {$montoDocentes} registrado en el período {$mes}/{$gestion}."
        );

        NotificacionService::avisarCierreMesAportes($mes, $gestion);

        return response()->json([
            'message' => "Aporte de docentes por Bs {$montoDocentes} registrado exitosamente.",
            'cierre' => $cierre->load('cerrador'),
        ]);
    }

    /**
     * Registrar o añadir aporte de la federación a un período ya registrado (Secretaría de Hacienda).
     */
    public function storeAporteFederacion(Request $request): JsonResponse
    {
        $this->authorize('create', Aporte::class);

        $request->validate([
            'mes' => 'required|integer|between:1,12',
            'gestion' => 'required|integer|min:2020|max:2050',
            'monto_federacion' => 'required|numeric|min:0.01',
        ]);

        $mes = (int) $request->mes;
        $gestion = (int) $request->gestion;
        $montoFederacion = (float) $request->monto_federacion;

        if (! app()->environment('testing') && ($mes !== (int) now()->month || $gestion !== (int) now()->year)) {
            return response()->json([
                'message' => 'Solo se pueden registrar aportes para el mes y año actual.',
            ], 422);
        }

        $cierre = MesCerrado::where('mes', $mes)->where('gestion', $gestion)->first();
        if (! $cierre) {
            $datos = [
                'mes' => $mes,
                'gestion' => $gestion,
                'total_impreso' => $montoFederacion,
                'total_digitado' => 0.00,
                'cerrado_por' => $request->user()->id,
                'fecha_cierre' => now(),
            ];
            if (Schema::hasColumn('meses_cerrados', 'monto_docentes')) {
                $datos['monto_docentes'] = 0.00;
            }
            if (Schema::hasColumn('meses_cerrados', 'monto_federacion')) {
                $datos['monto_federacion'] = $montoFederacion;
            }
            $cierre = MesCerrado::create($datos);
            $totalMes = $montoFederacion;
        } else {
            $montoDocentes = (Schema::hasColumn('meses_cerrados', 'monto_docentes') && isset($cierre->monto_docentes))
                ? (float) $cierre->monto_docentes
                : (float) $cierre->total_digitado;
            $totalMes = round($montoDocentes + $montoFederacion, 2);

            if (Schema::hasColumn('meses_cerrados', 'monto_federacion')) {
                $cierre->monto_federacion = $montoFederacion;
            }
            $cierre->total_digitado = $montoDocentes;
            $cierre->total_impreso = $totalMes;
            $cierre->save();
        }

        AuditoriaService::registrar(
            'Registro de aporte de federación',
            "Aporte de federación por Bs {$montoFederacion} añadido al período {$mes}/{$gestion}. Total consolidado: Bs {$totalMes}."
        );

        return response()->json([
            'message' => "Aporte de la federación por Bs {$montoFederacion} añadido exitosamente.",
            'cierre' => $cierre->load('cerrador'),
        ]);
    }

    /**
     * Consulta de Transparencia Institucional Mensual para docentes afiliados y directiva.
     * Retorna saldo inicial, ingresos del mes, egresos ejecutados en el mes, saldo final y comprobantes.
     */
    public function transparenciaMensual(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user->tienePermisoActivo('finanzas.ver-transparencia')) {
            return response()->json(['message' => 'Acceso denegado.'], 403);
        }

        $mes = (int) $request->input('mes', now()->month);
        $gestion = (int) $request->input('gestion', now()->year);

        // 1. Ingresos previos acumulados antes del mes seleccionado (saldo que venía de los meses anteriores)
        $ingresosPreviosCerrados = (float) MesCerrado::where(function ($q) use ($gestion, $mes) {
            $q->where('gestion', '<', $gestion)
                ->orWhere(function ($q2) use ($gestion, $mes) {
                    $q2->where('gestion', $gestion)->where('mes', '<', $mes);
                });
        })->sum('total_impreso');

        $ingresosPreviosSueltos = (float) Aporte::where('estado', 'conciliado')
            ->where(function ($q) use ($gestion, $mes) {
                $q->where('gestion', '<', $gestion)
                    ->orWhere(function ($q2) use ($gestion, $mes) {
                        $q2->where('gestion', $gestion)->where('mes', '<', $mes);
                    });
            })
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('meses_cerrados')
                    ->whereColumn('meses_cerrados.mes', 'aportes.mes')
                    ->whereColumn('meses_cerrados.gestion', 'aportes.gestion');
            })
            ->sum('monto');

        $totalIngresosPrevios = $ingresosPreviosCerrados + $ingresosPreviosSueltos;

        // 2. Egresos ejecutados acumulados antes del mes seleccionado
        $totalEgresosPrevios = (float) Egreso::where('estado', 'ejecutado')
            ->where(function ($q) use ($gestion, $mes) {
                $q->whereYear('fecha', '<', $gestion)
                    ->orWhere(function ($q2) use ($gestion, $mes) {
                        $q2->whereYear('fecha', $gestion)->whereMonth('fecha', '<', $mes);
                    });
            })
            ->sum('monto_real');

        $saldoInicial = round($totalIngresosPrevios - $totalEgresosPrevios, 2);

        // 3. Ingresos del mes seleccionado
        $cierre = MesCerrado::where('mes', $mes)->where('gestion', $gestion)->first();
        $ingresoMes = 0.00;
        $ingresoDaf = 0.00;
        $ingresoFederacion = 0.00;

        if ($cierre) {
            $ingresoMes = (float) $cierre->total_impreso;
            if (Schema::hasColumn('meses_cerrados', 'monto_docentes') && isset($cierre->monto_docentes)) {
                $ingresoDaf = (float) $cierre->monto_docentes;
                $ingresoFederacion = (float) ($cierre->monto_federacion ?? 0.00);
            } else {
                $ingresoDaf = (float) $cierre->total_digitado;
                $ingresoFederacion = max(0.0, round($ingresoMes - $ingresoDaf, 2));
            }
        }

        // 4. Egresos ejecutados en el mes seleccionado
        $egresosMes = Egreso::with('ejecutor')
            ->where('estado', 'ejecutado')
            ->whereYear('fecha', $gestion)
            ->whereMonth('fecha', $mes)
            ->orderBy('fecha', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $egresoMesTotal = (float) $egresosMes->sum('monto_real');
        $saldoDisponible = round($saldoInicial + $ingresoMes - $egresoMesTotal, 2);

        $nombresMeses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
        ];

        return response()->json([
            'mes' => $mes,
            'nombre_mes' => $nombresMeses[$mes] ?? '',
            'gestion' => $gestion,
            'saldo_inicial' => $saldoInicial,
            'saldo_acumulado_anterior' => $saldoInicial,
            'ingreso_mes' => $ingresoMes,
            'ingreso_daf' => $ingresoDaf,
            'ingreso_federacion' => $ingresoFederacion,
            'ingresos' => [
                'aporte_daf' => $ingresoDaf,
                'aporte_federacion' => $ingresoFederacion,
                'total' => $ingresoMes,
            ],
            'egreso_mes' => $egresoMesTotal,
            'total_egresos' => $egresoMesTotal,
            'saldo_disponible' => $saldoDisponible,
            'saldo_resultante' => $saldoDisponible,
            'esta_cerrado' => (bool) $cierre,
            'egresos' => $egresosMes,
        ]);
    }
}
