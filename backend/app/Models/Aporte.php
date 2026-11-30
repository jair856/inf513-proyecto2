<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Aporte extends Model
{
    /** @use HasFactory<Factory<self>> */
    use HasFactory;

    protected $fillable = [
        'docente_id',
        'mes',
        'gestion',
        'monto',
        'estado',
        'digitado_por',
        'fecha_digitacion',
    ];

    protected $casts = [
        'mes' => 'integer',
        'gestion' => 'integer',
        'monto' => 'decimal:2',
        'fecha_digitacion' => 'datetime',
    ];

    /**
     * @return BelongsTo<Docente, $this>
     */
    public function docente(): BelongsTo
    {
        return $this->belongsTo(Docente::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function digitador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'digitado_por');
    }
}
