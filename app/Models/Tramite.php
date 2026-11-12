<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tramite extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_seguimiento',
        'docente_id',
        'tipo',
        'tipo_certificacion',
        'motivo',
        'meses_reclamados',
        'archivo_respaldo',
        'estado',
        'archivo_resolucion',
        'resultado_reclamo',
        'respuesta',
        'fecha_resolucion',
        'resuelto_por',
    ];

    protected $casts = [
        'meses_reclamados' => 'array',
        'fecha_resolucion' => 'datetime',
    ];

    public function docente(): BelongsTo
    {
        return $this->belongsTo(Docente::class);
    }

    public function resolutor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resuelto_por');
    }
}

