<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AuditoriaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuditoriaController extends Controller
{
    public function __construct(
        protected AuditoriaService $auditoriaService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filtros = $request->only([
            'fecha_desde',
            'fecha_hasta',
            'accion',
            'user_id',
            'ip',
            'per_page',
            'page',
        ]);

        $resultado = $this->auditoriaService->listar($filtros);

        return response()->json($resultado);
    }
}
