<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Egreso extends Model
{
    /** @use HasFactory<Factory<self>> */
    use HasFactory;

    protected $fillable = [
        'fecha',
        'concepto',
        'justificacion',
        'monto',
        'estado',
        'motivo_rechazo',
        'registrado_por',
        'autorizado_por',
        'fecha_autorizacion',
        'monto_real',
        'justificativo_diferencia',
        'comprobante_ejecucion_path',
        'ejecutado_por',
        'fecha_ejecucion',
    ];

    protected $casts = [
        'fecha' => 'date',
        'monto' => 'decimal:2',
        'fecha_autorizacion' => 'datetime',
        'monto_real' => 'decimal:2',
        'fecha_ejecucion' => 'datetime',
        'registrado_por' => 'integer',
        'autorizado_por' => 'integer',
        'ejecutado_por' => 'integer',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function registrador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function autorizador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'autorizado_por');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function ejecutor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ejecutado_por');
    }
}
