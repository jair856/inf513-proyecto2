<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MesCerrado extends Model
{
    /** @use HasFactory<Factory<self>> */
    use HasFactory;

    protected $table = 'meses_cerrados';

    protected $fillable = [
        'mes',
        'gestion',
        'monto_docentes',
        'monto_federacion',
        'total_impreso',
        'total_digitado',
        'cerrado_por',
        'fecha_cierre',
    ];

    protected $casts = [
        'mes' => 'integer',
        'gestion' => 'integer',
        'monto_docentes' => 'decimal:2',
        'monto_federacion' => 'decimal:2',
        'total_impreso' => 'decimal:2',
        'total_digitado' => 'decimal:2',
        'fecha_cierre' => 'datetime',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function cerrador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cerrado_por');
    }
}
