<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * Devuelve el menú dinámico filtrado según los permisos del rol activo.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $permisosActivos = $user->permisosActivos();

        $items = MenuItem::query()
            ->where('activo', true)
            ->orderBy('orden')
            ->orderBy('id')
            ->get(['id', 'etiqueta', 'ruta', 'icono', 'orden', 'padre_id', 'permiso_requerido'])
            ->filter(function (MenuItem $item) use ($permisosActivos): bool {
                if ($item->permiso_requerido === null) {
                    return true;
                }

                return in_array($item->permiso_requerido, $permisosActivos, true);
            })
            ->values();

        return response()->json([
            'cargo_activo' => $user->active_cargo,
            'items' => $items,
        ]);
    }
}
