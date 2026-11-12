<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocenteEstadoHistorial extends Model
{
    use HasFactory;

    protected $table = 'docente_estado_historial';

    protected $fillable = [
        'docente_id',
        'estado_anterior',
        'estado_nuevo',
        'fecha',
        'responsable_id',
        'motivo',
    ];

    protected $casts = [
        'fecha' => 'datetime',
    ];

    public function docente(): BelongsTo
    {
        return $this->belongsTo(Docente::class);
    }

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }
}

