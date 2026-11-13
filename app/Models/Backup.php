<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Backup extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipo',
        'alcance',
        'nombre_archivo',
        'archivo_path',
        'tamano_bytes',
        'estado',
        'error_mensaje',
        'responsable_id',
    ];

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }

    protected $hidden = [
        'archivo_path',
    ];
}

