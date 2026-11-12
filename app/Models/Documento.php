<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Documento extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'tipo',
        'fecha',
        'gestion',
        'etiquetas',
        'archivo_path',
        'publicado',
        'es_reservado',
        'cargos_habilitados',
        'subido_por',
    ];

    protected $casts = [
        'fecha' => 'date',
        'gestion' => 'integer',
        'publicado' => 'boolean',
        'es_reservado' => 'boolean',
        'cargos_habilitados' => 'array',
    ];

    public function autor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'subido_por');
    }

    public function esVisiblePara(?User $user): bool
    {
        if (!$this->publicado) {
            return false;
        }

        // Si no es reservado, es público
        if (!$this->es_reservado) {
            return true;
        }

        // Si es reservado, Docente Afiliado nunca lo ve
        if (!$user || $user->isDocenteAfiliado()) {
            return false;
        }

        // Presidente siempre lo ve
        if ($user->isPresidente()) {
            return true;
        }

        // Verificar cargos expresamente habilitados
        $habilitados = $this->cargos_habilitados ?? [];
        return in_array($user->cargo, $habilitados);
    }
}

