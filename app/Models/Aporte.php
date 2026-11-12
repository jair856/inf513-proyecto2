<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Aporte extends Model
{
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

    public function docente(): BelongsTo
    {
        return $this->belongsTo(Docente::class);
    }

    public function digitador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'digitado_por');
    }
}

