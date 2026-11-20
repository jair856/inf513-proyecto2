<?php

namespace App\Services;

use App\Models\Backup;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class BackupService
{
    /**
     * Genera una copia de seguridad manual o automática (HU-63, CU-28).
     */
    public static function generarCopia(string $alcance = 'diario', string $tipo = 'manual', ?User $responsable = null): Backup
    {
        $fechaHora = now()->format('Y-m-d_His');
        $nombreBase = "backup_AUPFICH_{$alcance}_{$fechaHora}";
        $sqlFilename = "{$nombreBase}.sql";
        $zipFilename = "{$nombreBase}.zip";

        $storageDir = storage_path('app/backups');
        if (!file_exists($storageDir)) {
            mkdir($storageDir, 0755, true);
        }

        $zipPath = "{$storageDir}/{$zipFilename}";

        try {
            // Exportar datos de tablas clave en formato SQL dump
            $tablas = [
                'users', 'docentes', 'docente_estado_historial', 'meses_cerrados',
                'aportes', 'egresos', 'documentos',
                'avisos', 'mensajes_buzon', 'notificaciones_portal'
            ];

            $sqlContent = "-- AUPFICH Backup generado automáticamente/manualmente\n";
            $sqlContent .= "-- Fecha: " . now()->toIso8601String() . "\n";
            $sqlContent .= "-- Alcance: {$alcance} | Tipo: {$tipo}\n\n";

            foreach ($tablas as $tabla) {
                if (DB::getSchemaBuilder()->hasTable($tabla)) {
                    $rows = DB::table($tabla)->get();
                    $sqlContent .= "-- Tabla: {$tabla} (" . count($rows) . " registros)\n";
                    foreach ($rows as $row) {
                        $values = array_map(function ($val) {
                            if (is_null($val)) return 'NULL';
                            return "'" . addslashes((string)$val) . "'";
                        }, (array)$row);

                        $cols = implode('", "', array_keys((array)$row));
                        $vals = implode(', ', $values);
                        if (!empty($cols)) {
                            $sqlContent .= "INSERT INTO \"{$tabla}\" (\"{$cols}\") VALUES ({$vals});\n";
                        }
                    }
                    $sqlContent .= "\n";
                }
            }

            // Crear archivo ZIP con el volcado SQL
            $zip = new ZipArchive();
            if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
                $zip->addFromString($sqlFilename, $sqlContent);
                $zip->close();
            }

            $tamano = file_exists($zipPath) ? filesize($zipPath) : 0;

            $backup = Backup::create([
                'tipo' => $tipo,
                'alcance' => $alcance,
                'nombre_archivo' => $zipFilename,
                'archivo_path' => "backups/{$zipFilename}",
                'tamano_bytes' => $tamano,
                'estado' => 'exitoso',
                'responsable_id' => $responsable?->id,
            ]);

            AuditoriaService::registrar(
                "Copia de seguridad ({$tipo})",
                "Alcance: {$alcance}, Archivo: {$zipFilename}, Tamaño: {$tamano} bytes",
                $responsable
            );

            return $backup;
        } catch (\Throwable $e) {
            $backup = Backup::create([
                'tipo' => $tipo,
                'alcance' => $alcance,
                'nombre_archivo' => $zipFilename,
                'archivo_path' => null,
                'tamano_bytes' => 0,
                'estado' => 'fallido',
                'error_mensaje' => $e->getMessage(),
                'responsable_id' => $responsable?->id,
            ]);

            AuditoriaService::registrar(
                "Error en copia de seguridad ({$tipo})",
                "Error: {$e->getMessage()}",
                $responsable
            );

            throw $e;
        }
    }
}

