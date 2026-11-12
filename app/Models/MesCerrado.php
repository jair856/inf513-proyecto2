<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MesCerrado extends Model
{
    use HasFactory;

    protected $table = 'meses_cerrados';

    protected $fillable = [
        'mes',
        'gestion',
        'total_impreso',
        'total_digitado',
        'cerrado_por',
        'fecha_cierre',
    ];

    protected $casts = [
        'mes' => 'integer',
        'gestion' => 'integer',
        'total_impreso' => 'decimal:2',
        'total_digitado' => 'decimal:2',
        'fecha_cierre' => 'datetime',
    ];

    public function cerrador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cerrado_por');
    }
}

