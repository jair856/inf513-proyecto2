<?php

namespace App\Services;

use App\Models\Aviso;
use App\Models\Docente;
use App\Models\Documento;
use App\Models\Egreso;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class BusquedaService
{
    /**
     * @return array<string, mixed>
     */
    public function buscarAutenticado(string $termino, User $user): array
    {
        $q = trim($termino);
        if (mb_strlen($q) < 2) {
            return [
                'query' => $q,
                'docentes' => [],
                'documentos' => [],
                'avisos' => [],
                'egresos' => [],
                'usuarios' => [],
            ];
        }

        $docentes = [];
        if ($user->tienePermisoActivo('docentes.ver')) {
            $docentes = Docente::query()
                ->where(function (Builder $query) use ($q): void {
                    $query->where('nombres', 'like', "%{$q}%")
                        ->orWhere('apellidos', 'like', "%{$q}%")
                        ->orWhere('ci', 'like', "%{$q}%")
                        ->orWhere('codigo_docente', 'like', "%{$q}%")
                        ->orWhere('carrera', 'like', "%{$q}%");
                })
                ->limit(10)
                ->get(['id', 'nombres', 'apellidos', 'ci', 'codigo_docente', 'carrera', 'estado'])
                ->map(fn (Docente $d): array => [
                    'id' => $d->id,
                    'titulo' => "{$d->nombres} {$d->apellidos}",
                    'subtitulo' => "Cód: {$d->codigo_docente} | CI: {$d->ci} | Carrera: {$d->carrera}",
                    'estado' => $d->estado,
                    'tipo' => 'docente',
                    'url' => '/padron',
                ])
                ->values()
                ->all();
        }

        $documentos = [];
        if ($user->tienePermisoActivo('documentos.ver')) {
            $documentos = Documento::query()
                ->visiblesPara($user)
                ->where(function (Builder $query) use ($q): void {
                    $query->where('titulo', 'like', "%{$q}%")
                        ->orWhere('tipo', 'like', "%{$q}%")
                        ->orWhere('gestion', 'like', "%{$q}%");
                })
                ->limit(10)
                ->get(['id', 'titulo', 'tipo', 'gestion', 'fecha', 'es_reservado', 'publicado'])
                ->map(fn (Documento $doc): array => [
                    'id' => $doc->id,
                    'titulo' => $doc->titulo,
                    'subtitulo' => ucfirst((string) $doc->tipo).' (Gestión '.$doc->gestion.')'.($doc->es_reservado ? ' [Reservado]' : ''),
                    'tipo' => 'documento',
                    'url' => '/documentos',
                ])
                ->values()
                ->all();
        }

        $avisos = [];
        if ($user->tienePermisoActivo('avisos.ver')) {
            $avisoQuery = Aviso::query();
            if (! $user->tienePermisoActivo('avisos.crear') && ! $user->tienePermisoActivo('avisos.aprobar')) {
                $avisoQuery->where('estado', 'publicado');
            }
            $avisos = $avisoQuery
                ->where(function (Builder $query) use ($q): void {
                    $query->where('titulo', 'like', "%{$q}%")
                        ->orWhere('contenido', 'like', "%{$q}%")
                        ->orWhere('tipo', 'like', "%{$q}%");
                })
                ->limit(10)
                ->get(['id', 'titulo', 'tipo', 'estado', 'fecha_evento', 'created_at'])
                ->map(fn (Aviso $a): array => [
                    'id' => $a->id,
                    'titulo' => $a->titulo,
                    'subtitulo' => ucfirst((string) $a->tipo).' • Estado: '.ucfirst((string) $a->estado),
                    'tipo' => 'aviso',
                    'url' => '/calendario',
                ])
                ->values()
                ->all();
        }

        $egresos = [];
        if ($user->tienePermisoActivo('egresos.ver')) {
            $egresos = Egreso::query()
                ->where(function (Builder $query) use ($q): void {
                    $query->where('concepto', 'like', "%{$q}%")
                        ->orWhere('justificacion', 'like', "%{$q}%");
                })
                ->limit(10)
                ->get(['id', 'concepto', 'monto', 'monto_real', 'estado', 'fecha'])
                ->map(fn (Egreso $e): array => [
                    'id' => $e->id,
                    'titulo' => $e->concepto,
                    'subtitulo' => 'Monto: '.number_format((float) ($e->monto_real ?: $e->monto), 2).' Bs • '.ucfirst((string) $e->estado),
                    'tipo' => 'egreso',
                    'url' => '/finanzas/egresos',
                ])
                ->values()
                ->all();
        }

        $usuarios = [];
        if ($user->tienePermisoActivo('usuarios.ver')) {
            $usuarios = User::query()
                ->where(function (Builder $query) use ($q): void {
                    $query->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('cargo', 'like', "%{$q}%");
                })
                ->limit(10)
                ->get(['id', 'name', 'email', 'cargo', 'is_active'])
                ->map(fn (User $u): array => [
                    'id' => $u->id,
                    'titulo' => $u->name,
                    'subtitulo' => 'Cargo: '.str_replace('_', ' ', (string) $u->cargo).' ('.($u->is_active ? 'Activo' : 'Inactivo').')',
                    'tipo' => 'usuario',
                    'url' => '/usuarios',
                ])
                ->values()
                ->all();
        }

        return [
            'query' => $q,
            'docentes' => $docentes,
            'documentos' => $documentos,
            'avisos' => $avisos,
            'egresos' => $egresos,
            'usuarios' => $usuarios,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function buscarPublico(string $termino): array
    {
        $q = trim($termino);
        if (mb_strlen($q) < 2) {
            return [
                'query' => $q,
                'documentos' => [],
                'avisos' => [],
            ];
        }

        $documentos = Documento::query()
            ->where('publicado', true)
            ->where('es_reservado', false)
            ->where(function (Builder $query) use ($q): void {
                $query->where('titulo', 'like', "%{$q}%")
                    ->orWhere('tipo', 'like', "%{$q}%")
                    ->orWhere('gestion', 'like', "%{$q}%");
            })
            ->limit(10)
            ->get(['id', 'titulo', 'tipo', 'gestion', 'fecha'])
            ->map(fn (Documento $doc): array => [
                'id' => $doc->id,
                'titulo' => $doc->titulo,
                'subtitulo' => ucfirst((string) $doc->tipo).' • Gestión '.$doc->gestion,
                'tipo' => 'documento',
                'url' => '/',
            ])
            ->values()
            ->all();

        $avisos = Aviso::query()
            ->where('estado', 'publicado')
            ->where(function (Builder $query) use ($q): void {
                $query->where('titulo', 'like', "%{$q}%")
                    ->orWhere('contenido', 'like', "%{$q}%")
                    ->orWhere('tipo', 'like', "%{$q}%");
            })
            ->orderByDesc('id')
            ->limit(10)
            ->get(['id', 'titulo', 'tipo', 'fecha_evento', 'created_at'])
            ->map(fn (Aviso $a): array => [
                'id' => $a->id,
                'titulo' => $a->titulo,
                'subtitulo' => ucfirst((string) $a->tipo).($a->fecha_evento ? ' • '.$a->fecha_evento->format('d/m/Y') : ''),
                'tipo' => 'aviso',
                'url' => '/',
            ])
            ->values()
            ->all();

        return [
            'query' => $q,
            'documentos' => $documentos,
            'avisos' => $avisos,
        ];
    }
}
