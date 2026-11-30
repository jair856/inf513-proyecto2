<?php

namespace App\Services;

use App\Models\Aporte;
use App\Models\AuditLog;
use App\Models\Docente;
use App\Models\Documento;
use App\Models\Egreso;
use App\Models\MesCerrado;
use App\Models\PageCounter;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class EstadisticaService
{
    /**
     * @return array<string, mixed>
     */
    public function obtenerEstadisticas(): array
    {
        // 1. Aportes por mes (últimos 12 meses cerrados)
        $mesesCerrados = MesCerrado::query()
            ->orderBy('gestion', 'desc')
            ->orderBy('mes', 'desc')
            ->take(12)
            ->get()
            ->reverse()
            ->values();

        $aportesPorMes = $mesesCerrados->map(fn (MesCerrado $m): array => [
            'periodo' => sprintf('%02d/%d', $m->mes, $m->gestion),
            'mes' => $m->mes,
            'gestion' => $m->gestion,
            'monto_docentes' => (float) $m->monto_docentes,
            'monto_federacion' => (float) $m->monto_federacion,
            'total' => round((float) $m->monto_docentes + (float) $m->monto_federacion, 2),
        ])->all();

        // 2. Egresos por estado
        $egresosPorEstadoRaw = DB::table('egresos')
            ->select('estado', DB::raw('count(*) as cantidad'), DB::raw('sum(coalesce(monto_real, monto)) as total'))
            ->groupBy('estado')
            ->get();

        $estadosMap = [
            'pendiente' => ['cantidad' => 0, 'total' => 0.0],
            'autorizado' => ['cantidad' => 0, 'total' => 0.0],
            'ejecutado' => ['cantidad' => 0, 'total' => 0.0],
            'rechazado' => ['cantidad' => 0, 'total' => 0.0],
        ];

        foreach ($egresosPorEstadoRaw as $item) {
            $estadoStr = (string) $item->estado;
            if (isset($estadosMap[$estadoStr])) {
                $estadosMap[$estadoStr] = [
                    'cantidad' => (int) $item->cantidad,
                    'total' => round((float) $item->total, 2),
                ];
            }
        }

        $egresosPorEstado = [];
        foreach ($estadosMap as $estado => $datos) {
            $egresosPorEstado[] = [
                'estado' => ucfirst($estado),
                'estado_raw' => $estado,
                'cantidad' => $datos['cantidad'],
                'total' => $datos['total'],
            ];
        }

        // 3. Visitas por vista (Top 8 rutas más visitadas)
        $visitasPorVista = PageCounter::query()
            ->orderBy('total', 'desc')
            ->take(8)
            ->get(['ruta', 'total'])
            ->map(fn (PageCounter $pc): array => [
                'ruta' => $pc->ruta,
                'total' => (int) $pc->total,
            ])
            ->all();

        // 4. Inicios de sesión por día (últimos 14 días)
        $hace14Dias = now()->subDays(13)->startOfDay();
        $logsRecientes = AuditLog::query()
            ->where('accion', 'login')
            ->where('created_at', '>=', $hace14Dias)
            ->get(['created_at']);

        $conteoPorDia = [];
        for ($i = 13; $i >= 0; $i--) {
            $dia = now()->subDays($i)->format('Y-m-d');
            $conteoPorDia[$dia] = 0;
        }

        foreach ($logsRecientes as $log) {
            if ($log->created_at !== null) {
                $diaStr = $log->created_at->format('Y-m-d');
                if (isset($conteoPorDia[$diaStr])) {
                    $conteoPorDia[$diaStr]++;
                }
            }
        }

        $loginsPorDia = [];
        foreach ($conteoPorDia as $fecha => $cantidad) {
            $loginsPorDia[] = [
                'fecha' => $fecha,
                'dia' => Carbon::parse($fecha)->format('d/m'),
                'cantidad' => $cantidad,
            ];
        }

        // 5. Contadores y resumen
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

        return [
            'resumen' => [
                'docentes_activos' => Docente::where('estado', 'activo')->count(),
                'saldo_institucional' => $saldoDisponible,
                'documentos_publicados' => Documento::where('publicado', true)->count(),
                'egresos_ejecutados' => Egreso::where('estado', 'ejecutado')->count(),
            ],
            'aportes_por_mes' => $aportesPorMes,
            'egresos_por_estado' => $egresosPorEstado,
            'visitas_por_vista' => $visitasPorVista,
            'logins_por_dia' => $loginsPorDia,
        ];
    }
}
