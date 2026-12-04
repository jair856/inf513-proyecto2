<?php

namespace App\Services;

use App\Models\Aviso;
use App\Models\User;

class PortadaService
{
    /**
     * Obtiene la información pública institucional para la página de inicio.
     *
     * @return array<string, mixed>
     */
    public function obtenerPortada(): array
    {
        $presidente = User::query()
            ->where('cargo', 'presidente')
            ->where('is_active', true)
            ->value('name');

        $publicados = Aviso::query()
            ->where('estado', 'publicado')
            ->orderByDesc('fecha_publicacion')
            ->orderByDesc('id')
            ->get([
                'id',
                'tipo',
                'titulo',
                'contenido',
                'fecha_evento',
                'hora_evento',
                'lugar_evento',
                'fecha_publicacion',
                'created_at',
            ]);

        $formatear = static fn (Aviso $aviso): array => [
            'id' => $aviso->id,
            'tipo' => $aviso->tipo,
            'titulo' => $aviso->titulo,
            'contenido' => $aviso->contenido,
            'fecha_evento' => $aviso->fecha_evento?->format('Y-m-d'),
            'hora_evento' => $aviso->hora_evento,
            'lugar_evento' => $aviso->lugar_evento,
            'fecha_publicacion' => ($aviso->fecha_publicacion ?? $aviso->created_at)?->format('Y-m-d'),
        ];

        $avisosImportantes = $publicados
            ->whereIn('tipo', ['aviso', 'convocatoria'])
            ->take(3)
            ->map($formatear)
            ->values()
            ->all();

        $noticias = $publicados
            ->whereIn('tipo', ['comunicado', 'aviso'])
            ->take(4)
            ->map($formatear)
            ->values()
            ->all();

        $hoy = now()->startOfDay();

        $actividades = $publicados
            ->whereIn('tipo', ['actividad', 'convocatoria'])
            ->filter(fn (Aviso $a): bool => $a->fecha_evento !== null && $a->fecha_evento->gte($hoy))
            ->sortBy(fn (Aviso $a): string => $a->fecha_evento?->format('Y-m-d') ?? '9999-12-31')
            ->take(4)
            ->map($formatear)
            ->values()
            ->all();

        return [
            'presidente' => is_string($presidente) ? $presidente : null,
            'avisos_importantes' => $avisosImportantes,
            'noticias' => $noticias,
            'actividades' => $actividades,
        ];
    }
}
