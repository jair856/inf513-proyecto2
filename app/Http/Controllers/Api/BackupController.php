<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Backup;
use App\Services\AuditoriaService;
use App\Services\BackupService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BackupController extends Controller
{
    /**
     * Historial de copias de seguridad (HU-63, CU-28).
     * Rol: Solo Presidente.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user->isPresidente()) {
            return response()->json(['message' => 'Acceso denegado: solo Presidente puede acceder a las copias de seguridad.'], 403);
        }

        $backups = Backup::with('responsable')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($backups);
    }

    /**
     * Generar copia manual (HU-63, CU-28).
     * Requiere confirmación de la contraseña de Presidente.
     */
    public function generarManual(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user->isPresidente()) {
            return response()->json(['message' => 'Acceso denegado.'], 403);
        }

        $request->validate([
            'password' => 'required|string',
            'alcance' => 'required|in:diario,mensual,semestral,anual,gestion',
        ]);

        // Confirmar contraseña de Presidente por seguridad (HU-63)
        if (!Hash::check($request->password, $user->password)) {
            AuditoriaService::registrar(
                'Intento fallido de copia de seguridad',
                'Contraseña de confirmación incorrecta.',
                $user
            );

            return response()->json([
                'message' => 'La contraseña ingresada no es válida. No se pudo generar la copia de seguridad.',
            ], 422);
        }

        try {
            $backup = BackupService::generarCopia($request->alcance, 'manual', $user);

            return response()->json([
                'message' => "Copia de seguridad ({$request->alcance}) generada con éxito.",
                'backup' => $backup,
                'url_descarga' => url("/api/backups/{$backup->id}/descargar"),
            ], 201);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Ocurrió un error al generar la copia de seguridad: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Descargar archivo de la copia de seguridad (HU-63, CU-28).
     */
    public function descargar(Request $request, Backup $backup): BinaryFileResponse|JsonResponse
    {
        $user = $request->user();
        if (!$user->isPresidente()) {
            return response()->json(['message' => 'Acceso denegado.'], 403);
        }

        $storagePath = storage_path('app/' . $backup->archivo_path);
        if (!file_exists($storagePath)) {
            return response()->json(['message' => 'El archivo de respaldo no se encuentra en el servidor.'], 404);
        }

        AuditoriaService::registrar(
            'Descarga de copia de seguridad',
            "Descarga del archivo {$backup->nombre_archivo}",
            $user
        );

        return response()->download($storagePath, $backup->nombre_archivo);
    }
}

