<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Documento extends Model
{
    /** @use HasFactory<Factory<self>> */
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

    /**
     * @return BelongsTo<User, $this>
     */
    public function autor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'subido_por');
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeVisiblesPara(Builder $query, ?User $user): Builder
    {
        if ($user?->isPresidente()) {
            return $query;
        }

        if ($user === null || $user->isDocenteAfiliado()) {
            return $query->where('publicado', true)
                ->where('es_reservado', false);
        }

        return $query->where(function (Builder $query) use ($user): void {
            $query->where('es_reservado', false);

            if ($user->isSecretarioGeneral()) {
                $query->orWhereJsonContains('cargos_habilitados', 'secretario_general');
            }

            if ($user->isSecretarioHacienda()) {
                $query->orWhereJsonContains('cargos_habilitados', 'secretario_hacienda');
            }
        });
    }

    public function esVisiblePara(?User $user): bool
    {
        return static::query()
            ->whereKey($this->getKey())
            ->visiblesPara($user)
            ->exists();
    }
}
