<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BuscarRequest;
use App\Models\User;
use App\Services\BusquedaService;
use Illuminate\Http\JsonResponse;

class BusquedaController extends Controller
{
    public function __construct(
        protected BusquedaService $busquedaService
    ) {}

    public function buscar(BuscarRequest $request): JsonResponse
    {
        $q = (string) $request->input('q', '');
        /** @var User $user */
        $user = $request->user();

        $resultados = $this->busquedaService->buscarAutenticado($q, $user);

        return response()->json($resultados);
    }

    public function buscarPublico(BuscarRequest $request): JsonResponse
    {
        $q = (string) $request->input('q', '');

        $resultados = $this->busquedaService->buscarPublico($q);

        return response()->json($resultados);
    }
}
