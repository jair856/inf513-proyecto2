<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificacionPortal extends Model
{
    /** @use HasFactory<Factory<self>> */
    use HasFactory;

    protected $table = 'notificaciones_portal';

    protected $fillable = [
        'user_id',
        'cargo_destino',
        'titulo',
        'mensaje',
        'enlace',
        'leido',
    ];

    protected $casts = [
        'leido' => 'boolean',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
