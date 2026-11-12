<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArchivoService
{
    /**
     * Guarda y valida un archivo subido (SRV-03).
     */
    public static function guardar(UploadedFile $file, string $carpeta = 'archivos', array $allowedExtensions = ['pdf', 'png', 'jpg', 'jpeg']): string
    {
        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, $allowedExtensions)) {
            throw new \InvalidArgumentException("Formato no permitido (.{$extension}). Permitidos: " . implode(', ', $allowedExtensions));
        }

        $filename = Str::random(30) . '.' . $extension;
        $path = $file->storeAs("public/{$carpeta}", $filename);

        return Storage::url($path);
    }
}

