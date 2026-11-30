<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\BusquedaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BusquedaController extends Controller
{
    public function __construct(
        protected BusquedaService $busquedaService
    ) {}

    public function buscar(Request $request): JsonResponse
    {
        $q = (string) $request->query('q', '');
        /** @var User $user */
        $user = $request->user();

        $resultados = $this->busquedaService->buscarAutenticado($q, $user);

        return response()->json($resultados);
    }

    public function buscarPublico(Request $request): JsonResponse
    {
        $q = (string) $request->query('q', '');

        $resultados = $this->busquedaService->buscarPublico($q);

        return response()->json($resultados);
    }
}
