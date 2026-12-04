<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PortadaService;
use Illuminate\Http\JsonResponse;

class PublicoController extends Controller
{
    public function __construct(
        protected PortadaService $portadaService
    ) {}

    /**
     * Devuelve los avisos publicados y datos públicos de portada institucional.
     */
    public function portada(): JsonResponse
    {
        return response()->json($this->portadaService->obtenerPortada());
    }
}
