<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Sanctum\PersonalAccessToken;
use Laravel\Sanctum\TransientToken;

class User extends Authenticatable
{
    /** @use HasApiTokens<PersonalAccessToken> */
    use HasApiTokens;

    /** @use HasFactory<UserFactory> */
    use HasFactory;

    use Notifiable;

    private const CARGOS_DIRECTIVOS = [
        'presidente',
        'secretario_general',
        'secretario_hacienda',
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'cargo',
        'ci',
        'codigo_acceso',
        'must_change_password',
        'is_active',
        'docente_id',
    ];

    protected $hidden = [
        'password',
        'ci',
    ];

    protected $casts = [
        'password' => 'hashed',
        'must_change_password' => 'boolean',
        'is_active' => 'boolean',
        'docente_id' => 'integer',
    ];

    /**
     * Token actual asociado al usuario (Bearer, cookie SPA/TransientToken o sin token).
     */
    public function currentAccessToken(): PersonalAccessToken|TransientToken|null
    {
        return $this->accessToken;
    }

    /**
     * @return BelongsTo<Docente, $this>
     */
    public function docente(): BelongsTo
    {
        return $this->belongsTo(Docente::class);
    }

    /**
     * @return HasMany<PushSubscription, $this>
     */
    public function pushSubscriptions(): HasMany
    {
        return $this->hasMany(PushSubscription::class);
    }

    public static function titularActivoDeCargo(string $cargo, ?int $excluirUserId = null): ?self
    {
        if (! in_array($cargo, self::CARGOS_DIRECTIVOS, true)) {
            return null;
        }

        return self::query()
            ->where('cargo', $cargo)
            ->where('is_active', true)
            ->when($excluirUserId !== null, fn ($query) => $query->where('id', '!=', $excluirUserId))
            ->first();
    }

    public function getActiveCargoAttribute(): string
    {
        $token = $this->currentAccessToken();
        if ($token instanceof PersonalAccessToken && is_array($token->abilities)) {
            foreach ($token->abilities as $ab) {
                if (str_starts_with($ab, 'cargo:')) {
                    return substr($ab, 6);
                }
            }
        }

        return $this->cargo ?? 'docente_afiliado';
    }

    public static function cargoLabel(?string $cargo): string
    {
        return match ($cargo) {
            'presidente' => 'Presidente',
            'secretario_general' => 'Secretario General',
            'secretario_hacienda' => 'Secretario de Hacienda',
            'docente_afiliado' => 'Docente Afiliado',
            default => 'seleccionado',
        };
    }

    public function isPresidente(): bool
    {
        return $this->active_cargo === 'presidente';
    }

    public function isSecretarioGeneral(): bool
    {
        return $this->active_cargo === 'secretario_general';
    }

    public function isSecretarioHacienda(): bool
    {
        return $this->active_cargo === 'secretario_hacienda';
    }

    public function isDocenteAfiliado(): bool
    {
        return $this->active_cargo === 'docente_afiliado';
    }
}
