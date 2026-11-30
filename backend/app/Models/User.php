<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Sanctum\PersonalAccessToken;
use Laravel\Sanctum\TransientToken;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasApiTokens<PersonalAccessToken> */
    use HasApiTokens;

    /** @use HasFactory<UserFactory> */
    use HasFactory;

    use HasRoles;
    use Notifiable;

    protected string $guard_name = 'web';

    private const CARGOS_VALIDOS = [
        'presidente',
        'secretario_general',
        'secretario_hacienda',
        'docente_afiliado',
    ];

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

    protected static function booted(): void
    {
        static::saved(function (self $user): void {
            if ($user->wasRecentlyCreated || $user->wasChanged(['cargo', 'docente_id'])) {
                $user->sincronizarRolesPorCargo();
            }
        });
    }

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

    /**
     * @return list<string>
     */
    public function rolesEsperadosPorCargo(): array
    {
        $cargoBase = in_array($this->cargo, self::CARGOS_VALIDOS, true)
            ? $this->cargo
            : 'docente_afiliado';

        $roles = [$cargoBase];

        if ($this->docente_id !== null && $cargoBase !== 'docente_afiliado') {
            $roles[] = 'docente_afiliado';
        }

        return $roles;
    }

    public function sincronizarRolesPorCargo(): self
    {
        $rolesTable = config('permission.table_names.roles', 'roles');

        if (! Schema::hasTable($rolesTable)) {
            return $this;
        }

        $rolesEsperados = $this->rolesEsperadosPorCargo();
        $rolesDisponibles = Role::query()
            ->where('guard_name', $this->guard_name)
            ->whereIn('name', $rolesEsperados)
            ->pluck('name')
            ->all();

        if ($rolesDisponibles === []) {
            return $this;
        }

        $this->syncRoles($rolesDisponibles);
        $this->unsetRelation('roles');

        return $this;
    }

    /**
     * Permisos efectivos según el rol activo del token Sanctum (nunca la unión de todos los roles).
     *
     * @return list<string>
     */
    public function permisosActivos(): array
    {
        return $this->permisosDeCargo($this->active_cargo);
    }

    /**
     * @return list<string>
     */
    public function permisosDeCargo(string $cargo): array
    {
        if (! $this->hasRole($cargo)) {
            return [];
        }

        $rol = $this->roles->firstWhere('name', $cargo);

        if (! $rol instanceof Role) {
            $rol = Role::query()
                ->with('permissions')
                ->where('name', $cargo)
                ->where('guard_name', $this->guard_name)
                ->first();
        }

        if (! $rol instanceof Role) {
            return [];
        }

        $nombres = [];
        foreach ($rol->permissions as $permiso) {
            $nombres[] = (string) $permiso->name;
        }

        return $nombres;
    }

    public function tienePermisoActivo(string $permiso): bool
    {
        return in_array($permiso, $this->permisosActivos(), true);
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
