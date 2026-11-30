<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Throwable;

class AuditoriaService
{
    /**
     * Registra un evento de auditoría en base de datos sin interrumpir la operación de negocio.
     */
    public static function registrar(string $accion, mixed $detalles = null, ?User $user = null): void
    {
        try {
            $req = request();
            $userId = $user instanceof User
                ? $user->id
                : (auth('sanctum')->id() ?? auth()->id());

            $detallesTexto = match (true) {
                $detalles === null => null,
                is_string($detalles) => $detalles,
                default => json_encode($detalles, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: null,
            };

            $ruta = $req->path();
            if ($ruta !== '' && ! str_starts_with($ruta, '/')) {
                $ruta = '/'.$ruta;
            }

            AuditLog::create([
                'user_id' => is_numeric($userId) ? (int) $userId : null,
                'accion' => mb_substr($accion, 0, 150),
                'detalles' => $detallesTexto,
                'ip' => $req->ip(),
                'user_agent' => $req->userAgent(),
                'ruta' => $ruta !== '' ? mb_substr($ruta, 0, 255) : null,
                'created_at' => now(),
            ]);
        } catch (Throwable) {
            // Nunca interrumpir la operación de negocio si falla la escritura en bitácora.
        }
    }

    /**
     * Consulta paginada y filtrada de registros de bitácora para la vista de auditoría.
     *
     * @param  array<string, mixed>  $filtros
     * @return array<string, mixed>
     */
    public function listar(array $filtros = []): array
    {
        $query = AuditLog::with(['user:id,name,email,cargo']);

        if (! empty($filtros['fecha_desde']) && is_string($filtros['fecha_desde'])) {
            $query->whereDate('created_at', '>=', $filtros['fecha_desde']);
        }

        if (! empty($filtros['fecha_hasta']) && is_string($filtros['fecha_hasta'])) {
            $query->whereDate('created_at', '<=', $filtros['fecha_hasta']);
        }

        if (! empty($filtros['accion']) && is_string($filtros['accion'])) {
            $query->where('accion', $filtros['accion']);
        }

        if (! empty($filtros['user_id']) && is_numeric($filtros['user_id'])) {
            $query->where('user_id', (int) $filtros['user_id']);
        }

        if (! empty($filtros['ip']) && is_string($filtros['ip'])) {
            $ip = trim($filtros['ip']);
            $query->where('ip', 'like', "%{$ip}%");
        }

        $perPage = isset($filtros['per_page']) && is_numeric($filtros['per_page'])
            ? max(5, min(100, (int) $filtros['per_page']))
            : 20;

        $logs = $query->orderBy('id', 'desc')->paginate($perPage);

        // Resumen de intentos fallidos en las últimas 24 horas por IP
        $intentosFallidos = DB::table('audit_logs')
            ->where('accion', 'login_fallido')
            ->where('created_at', '>=', now()->subHours(24))
            ->select('ip', DB::raw('count(*) as intentos'), DB::raw('max(created_at) as ultimo_intento'))
            ->groupBy('ip')
            ->orderByDesc('intentos')
            ->limit(5)
            ->get()
            ->map(fn ($r): array => [
                'ip' => $r->ip ? (string) $r->ip : null,
                'intentos' => (int) $r->intentos,
                'ultimo_intento' => $r->ultimo_intento ? (string) $r->ultimo_intento : null,
            ])
            ->values()
            ->all();

        // Lista de acciones distintas para selector de filtros
        $acciones = AuditLog::query()
            ->select('accion')
            ->distinct()
            ->orderBy('accion')
            ->pluck('accion')
            ->all();

        return [
            'logs' => $logs,
            'resumen_intentos_fallidos' => $intentosFallidos,
            'acciones_disponibles' => $acciones,
        ];
    }
}
