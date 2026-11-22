<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Egreso extends Model
{
    use HasFactory;

    protected $fillable = [
        'fecha',
        'concepto',
        'monto',
        'beneficiario',
        'comprobante_path',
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
    ];

    public function registrador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }

    public function autorizador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'autorizado_por');
    }

    public function ejecutor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ejecutado_por');
    }
}

