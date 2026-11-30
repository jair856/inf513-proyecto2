<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageCounter extends Model
{
    protected $table = 'page_counters';

    protected $fillable = [
        'ruta',
        'total',
    ];

    protected $casts = [
        'total' => 'integer',
    ];
}
