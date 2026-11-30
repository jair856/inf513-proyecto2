<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Docente extends Model
{
    /** @use HasFactory<Factory<self>> */
    use HasFactory;

    protected $fillable = [
        'nombres',
        'apellidos',
        'ci',
        'codigo_docente',
        'carrera',
        'celular',
        'direccion',
        'email',
        'estado',
    ];

    /**
     * @return HasOne<User, $this>
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }

    /**
     * @return HasMany<Aporte, $this>
     */
    public function aportes(): HasMany
    {
        return $this->hasMany(Aporte::class);
    }

    /**
     * @return HasMany<DocenteEstadoHistorial, $this>
     */
    public function historialEstados(): HasMany
    {
        return $this->hasMany(DocenteEstadoHistorial::class);
    }

    public function getNombreCompletoAttribute(): string
    {
        return "{$this->nombres} {$this->apellidos}";
    }
}
