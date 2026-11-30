<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MensajeBuzon extends Model
{
    /** @use HasFactory<Factory<self>> */
    use HasFactory;

    protected $table = 'mensajes_buzon';

    protected $fillable = [
        'user_id',
        'tipo',
        'asunto',
        'mensaje',
        'estado',
        'respuesta',
        'fecha_estimada',
        'respondido_por',
        'fecha_respuesta',
    ];

    protected $casts = [
        'fecha_estimada' => 'date:Y-m-d',
        'fecha_respuesta' => 'datetime',
        'user_id' => 'integer',
        'respondido_por' => 'integer',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function autor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function respondedor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'respondido_por');
    }
}
