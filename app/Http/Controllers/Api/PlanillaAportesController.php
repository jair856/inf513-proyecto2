<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CierreMesRequest;
use App\Models\Aporte;
use App\Models\Docente;
use App\Models\MesCerrado;
use App\Services\AuditoriaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlanillaAportesController extends Controller
{
    /**
     * Verificar si el mes de la planilla está abierto o cerrado (CU-08, CU-09).
     */
    public function estadoMes(Request $request): JsonResponse
    {
        if (!$request->user()?->isSecretarioHacienda()) {
            return response()->json([
                'message' => 'Acceso denegado: solo Secretario/a de Hacienda puede consultar la planilla.',
            ], 403);
        }

        $mes = (int) $request->input('mes', now()->month);
        $gestion = (int) $request->input('gestion', now()->year);

        $cierre = MesCerrado::where('mes', $mes)->where('gestion', $gestion)->first();

        $sumaDigitada = (float) Aporte::where('mes', $mes)
            ->where('gestion', $gestion)
            ->sum('monto');

        $cantidadAportes = Aporte::where('mes', $mes)
            ->where('gestion', $gestion)
            ->count();

        return response()->json([
            'mes' => $mes,
            'gestion' => $gestion,
            'esta_cerrado' => (bool) $cierre,
            'datos_cierre' => $cierre,
            'suma_digitada' => $sumaDigitada,
            'cantidad_aportes' => $cantidadAportes,
        ]);
    }

    /**
     * Listar aportes digitados en el mes seleccionado.
     */
    public function listarAportesMes(Request $request): JsonResponse
    {
        if (!$request->user()?->isSecretarioHacienda()) {
            return response()->json([
                'message' => 'Acceso denegado: solo Secretario/a de Hacienda puede consultar la planilla.',
            ], 403);
        }

        $mes = (int) $request->input('mes', now()->month);
        $gestion = (int) $request->input('gestion', now()->year);

        $aportes = Aporte::with(['docente', 'digitador'])
            ->where('mes', $mes)
            ->where('gestion', $gestion)
            ->orderBy('id', 'desc')
            ->get();

        return response()->json($aportes);
    }

    /**
     * Digitación de aportes de la planilla mensual DAF (HU-14, CU-08).
     * Rol: Secretario/a de Hacienda.
     * Cuota fija: 100 Bs/mes (RN-08).
     */
    public function storeAporte(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user->isSecretarioHacienda()) {
            return response()->json([
                'message' => 'Acceso denegado: solo Secretario/a de Hacienda puede digitar la planilla de aportes.',
            ], 403);
        }

        $request->validate([
            'docente_id' => 'required|exists:docentes,id',
            'mes' => 'required|integer|between:1,12',
            'gestion' => 'required|integer|min:2020|max:2050',
            'monto' => 'nullable|numeric', // Cuota fija 100 Bs/mes por defecto
        ]);

        $mes = (int) $request->mes;
        $gestion = (int) $request->gestion;

        // Verificar si el mes ya está cerrado (CU-08: A2)
        $mesCerrado = MesCerrado::where('mes', $mes)->where('gestion', $gestion)->exists();
        if ($mesCerrado) {
            return response()->json([
                'message' => 'El mes seleccionado ya se encuentra cerrado. No se pueden registrar ni modificar aportes.',
            ], 422);
        }

        // Verificar si ya existe aporte para ese docente en ese mes (CU-08: A1)
        $existe = Aporte::where('docente_id', $request->docente_id)
            ->where('mes', $mes)
            ->where('gestion', $gestion)
            ->exists();

        if ($existe) {
            return response()->json([
                'message' => 'El aporte de este docente para el mes y gestión seleccionados ya ha sido registrado previamente.',
            ], 422);
        }

        $docente = Docente::findOrFail($request->docente_id);

        $monto = $request->monto ? (float)$request->monto : 100.00; // RN-08 cuota fija

        $aporte = Aporte::create([
            'docente_id' => $docente->id,
            'mes' => $mes,
            'gestion' => $gestion,
            'monto' => $monto,
            'estado' => 'conciliado',
            'digitado_por' => $user->id,
            'fecha_digitacion' => now(),
        ]);

        AuditoriaService::registrar(
            'Digitación de aporte DAF',
            "Aporte de Bs {$monto} registrado para el docente {$docente->nombre_completo} ({$mes}/{$gestion})."
        );

        return response()->json([
            'message' => 'Aporte registrado correctamente.',
            'aporte' => $aporte->load('docente'),
        ], 201);
    }

    /**
     * Eliminar aporte digitado (solo si el mes no está cerrado).
     */
    public function destroyAporte(Request $request, Aporte $aporte): JsonResponse
    {
        $user = $request->user();
        if (!$user->isSecretarioHacienda()) {
            return response()->json(['message' => 'Acceso denegado: solo Secretario/a de Hacienda puede eliminar aportes.'], 403);
        }

        $mesCerrado = MesCerrado::where('mes', $aporte->mes)->where('gestion', $aporte->gestion)->exists();
        if ($mesCerrado) {
            return response()->json(['message' => 'No se puede eliminar aportes de un mes cerrado.'], 422);
        }

        $docenteNombre = $aporte->docente?->nombre_completo;
        $aporte->delete();

        AuditoriaService::registrar(
            'Eliminación de aporte',
            "Se eliminó el aporte de {$docenteNombre} para {$aporte->mes}/{$aporte->gestion}."
        );

        return response()->json(['message' => 'Aporte eliminado con éxito.']);
    }

    /**
     * Validación del total de la planilla y cierre del mes (HU-15, CU-09).
     * Rol: Secretario/a de Hacienda.
     */
    public function validarYCerrarMes(CierreMesRequest $request): JsonResponse
    {
        $user = $request->user();

        $mes = (int) $request->mes;
        $gestion = (int) $request->gestion;
        $totalImpreso = (float) $request->total_impreso;

        // Verificar si ya está cerrado
        if (MesCerrado::where('mes', $mes)->where('gestion', $gestion)->exists()) {
            return response()->json([
                'message' => 'Este mes ya se encuentra cerrado.',
            ], 422);
        }

        $sumaDigitada = (float) Aporte::where('mes', $mes)
            ->where('gestion', $gestion)
            ->sum('monto');

        $diferencia = round($sumaDigitada - $totalImpreso, 2);

        // Si la suma no coincide exactamente (CU-09: A1)
        if (abs($diferencia) > 0.001) {
            return response()->json([
                'coincide' => false,
                'message' => "La suma digitada (Bs {$sumaDigitada}) no coincide con el total impreso de la planilla (Bs {$totalImpreso}). Diferencia: Bs {$diferencia}.",
                'suma_digitada' => $sumaDigitada,
                'total_impreso' => $totalImpreso,
                'diferencia' => $diferencia,
            ], 422);
        }

        // Si coincide, cerrar el mes
        $cierre = MesCerrado::create([
            'mes' => $mes,
            'gestion' => $gestion,
            'total_impreso' => $totalImpreso,
            'total_digitado' => $sumaDigitada,
            'cerrado_por' => $user->id,
            'fecha_cierre' => now(),
        ]);

        AuditoriaService::registrar(
            'Cierre de mes de planilla DAF',
            "Mes {$mes}/{$gestion} cerrado exitosamente. Total verificado: Bs {$totalImpreso}."
        );

        return response()->json([
            'coincide' => true,
            'message' => "El mes {$mes}/{$gestion} ha sido cerrado satisfactoriamente.",
            'cierre' => $cierre,
        ]);
    }

    /**
     * Consulta de mis aportes (HU-17, CU-10).
     * Rol: Docente Afiliado (solo ve sus propios aportes).
     */
    public function misAportes(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user->isDocenteAfiliado()) {
            return response()->json([
                'message' => 'Acceso denegado: solo Docente Afiliado puede consultar sus aportes.',
            ], 403);
        }

        if (!$user->docente_id) {
            return response()->json([
                'message' => 'No tiene un registro de docente asociado a su cuenta.',
            ], 422);
        }

        $gestion = $request->input('gestion', now()->year);

        $aportes = Aporte::where('docente_id', $user->docente_id)
            ->where('gestion', $gestion)
            ->orderBy('mes', 'asc')
            ->get();

        // Obtener meses cerrados para verificar estado
        $mesesCerrados = MesCerrado::where('gestion', $gestion)
            ->pluck('mes')
            ->toArray();

        // Mapear los 12 meses
        $nombresMeses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];

        $reporteMensual = [];
        for ($m = 1; $m <= 12; $m++) {
            $regAporte = $aportes->firstWhere('mes', $m);
            $estaCerrado = in_array($m, $mesesCerrados);

            $reporteMensual[] = [
                'mes' => $m,
                'nombre_mes' => $nombresMeses[$m],
                'gestion' => $gestion,
                'registrado' => (bool) $regAporte,
                'monto' => $regAporte ? (float)$regAporte->monto : 0.00,
                'estado' => $regAporte ? ($estaCerrado ? 'conciliado' : 'pendiente') : 'no_registrado',
                'fecha_digitacion' => $regAporte?->fecha_digitacion,
            ];
        }

        return response()->json([
            'docente' => $user->docente,
            'gestion' => (int) $gestion,
            'meses' => $reporteMensual,
            'total_aportado' => $aportes->sum('monto'),
        ]);
    }
}

