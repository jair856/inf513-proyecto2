<?php

namespace App\Services;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ArchivoService
{
    /**
     * Guarda y valida un archivo subido (SRV-03).
     *
     * @param  array<int, string>  $allowedExtensions
     */
    public static function guardar(UploadedFile $file, string $carpeta = 'archivos', array $allowedExtensions = ['pdf', 'png', 'jpg', 'jpeg']): string
    {
        $extension = strtolower($file->getClientOriginalExtension());
        if (! in_array($extension, $allowedExtensions)) {
            throw new \InvalidArgumentException("Formato no permitido (.{$extension}). Permitidos: ".implode(', ', $allowedExtensions));
        }

        $filename = Str::random(30).'.'.$extension;
        $path = $file->storeAs("public/{$carpeta}", $filename);
        if ($path === false) {
            throw new \RuntimeException('No se pudo almacenar el archivo.');
        }

        return Storage::url($path);
    }

    /**
     * Resuelve una ruta de archivo almacenada en la BD sin confiar en la petición.
     *
     * @param  array<int, string>  $carpetasPermitidas
     * @param  array<int, string>  $extensionesPermitidas
     */
    public static function rutaLocal(?string $url, array $carpetasPermitidas, array $extensionesPermitidas): ?string
    {
        if ($url === null || trim($url) === '') {
            return null;
        }

        if (str_contains($url, "\0") || str_contains($url, '\\')) {
            return null;
        }

        $path = parse_url($url, PHP_URL_PATH);
        if (! is_string($path) || $path === '') {
            return null;
        }

        $path = rawurldecode($path);
        if (str_contains($path, "\0") || str_contains($path, '\\')) {
            return null;
        }

        $path = ltrim($path, '/');
        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, strlen('storage/'));
        }
        if (str_starts_with($path, 'public/')) {
            $path = substr($path, strlen('public/'));
        }

        $segmentos = explode('/', $path);
        if (count($segmentos) !== 2) {
            return null;
        }

        [$carpeta, $archivo] = $segmentos;

        if ($carpeta === '' || $archivo === ''
            || str_starts_with($carpeta, '.')
            || str_starts_with($archivo, '.')
            || basename($archivo) !== $archivo
            || ! in_array($carpeta, $carpetasPermitidas, true)) {
            return null;
        }

        $extension = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
        $extensionesPermitidas = array_map(
            static fn (string $permitida): string => strtolower($permitida),
            $extensionesPermitidas
        );

        if ($extension === '' || ! in_array($extension, $extensionesPermitidas, true)) {
            return null;
        }

        $basePublica = Storage::disk('local')->path('public');
        $carpetaFisica = $basePublica.DIRECTORY_SEPARATOR.$carpeta;
        $archivoFisico = $carpetaFisica.DIRECTORY_SEPARATOR.$archivo;

        $basePublicaReal = realpath($basePublica);
        $carpetaReal = realpath($carpetaFisica);
        $archivoReal = realpath($archivoFisico);

        if ($basePublicaReal === false || $carpetaReal === false || $archivoReal === false) {
            return null;
        }

        if (! str_starts_with($carpetaReal, $basePublicaReal.DIRECTORY_SEPARATOR)
            || ! str_starts_with($archivoReal, $carpetaReal.DIRECTORY_SEPARATOR)
            || ! is_file($archivoReal)
            || ! is_readable($archivoReal)) {
            return null;
        }

        return $archivoReal;
    }

    /**
     * Devuelve un archivo privado para visualización inline o un 404 genérico.
     *
     * @param  array<int, string>  $carpetasPermitidas
     * @param  array<int, string>  $extensionesPermitidas
     */
    public static function respuestaArchivo(
        ?string $url,
        array $carpetasPermitidas,
        array $extensionesPermitidas,
        string $nombreBase,
        string $mensajeSinArchivo,
        string $mensajeNoDisponible
    ): BinaryFileResponse|JsonResponse {
        if ($url === null || trim($url) === '') {
            return response()->json(['message' => $mensajeSinArchivo], 404);
        }

        $ruta = self::rutaLocal($url, $carpetasPermitidas, $extensionesPermitidas);
        if ($ruta === null) {
            return response()->json(['message' => $mensajeNoDisponible], 404);
        }

        $extension = strtolower(pathinfo($ruta, PATHINFO_EXTENSION));
        $tiposContenido = [
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'xls' => 'application/vnd.ms-excel',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'ppt' => 'application/vnd.ms-powerpoint',
            'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'odt' => 'application/vnd.oasis.opendocument.text',
            'ods' => 'application/vnd.oasis.opendocument.spreadsheet',
            'odp' => 'application/vnd.oasis.opendocument.presentation',
            'txt' => 'text/plain',
            'csv' => 'text/csv',
            'rtf' => 'application/rtf',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
        ];

        if (! isset($tiposContenido[$extension])) {
            return response()->json(['message' => $mensajeNoDisponible], 404);
        }

        $nombre = preg_replace('/[^A-Za-z0-9._-]+/', '-', $nombreBase);
        $nombre = is_string($nombre) ? trim($nombre, '.-') : '';
        $nombre = $nombre !== '' ? $nombre : 'archivo';
        $nombre .= '.'.$extension;

        $response = response()->file($ruta, [
            'Content-Type' => $tiposContenido[$extension],
            'Content-Disposition' => 'inline; filename="'.$nombre.'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);

        $response->setPrivate();
        $response->headers->set('Cache-Control', 'private, no-store');

        return $response;
    }
}
