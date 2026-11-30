<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\EstadisticaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EstadisticaController extends Controller
{
    public function __construct(
        protected EstadisticaService $estadisticaService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $estadisticas = $this->estadisticaService->obtenerEstadisticas();

        return response()->json($estadisticas);
    }
}
