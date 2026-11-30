<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Aviso extends Model
{
    /** @use HasFactory<Factory<self>> */
    use HasFactory;

    protected $fillable = [
        'tipo',
        'titulo',
        'contenido',
        'fecha_evento',
        'hora_evento',
        'lugar_evento',
        'orden_del_dia',
        'estado',
        'observacion',
        'redactado_por',
        'aprobado_por',
        'fecha_publicacion',
    ];

    protected $casts = [
        'fecha_evento' => 'date',
        'fecha_publicacion' => 'datetime',
        'redactado_por' => 'integer',
        'aprobado_por' => 'integer',
    ];

    protected $appends = [
        'fecha_efectiva',
    ];

    public function getFechaEfectivaAttribute(): ?string
    {
        if ($this->fecha_evento) {
            return $this->fecha_evento->format('Y-m-d');
        }
        if ($this->fecha_publicacion) {
            return $this->fecha_publicacion->format('Y-m-d');
        }
        if ($this->created_at) {
            return $this->created_at->format('Y-m-d');
        }

        return null;
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function redactor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'redactado_por');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function aprobador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'aprobado_por');
    }
}
