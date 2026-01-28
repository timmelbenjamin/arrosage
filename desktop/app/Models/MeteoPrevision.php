<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MeteoPrevision extends Model
{
    use HasFactory;

    protected $table = 'meteo_previsions';

    protected $fillable = [
        'timestamp',
        't_c',
        'hr_pct',
        'vent_ms',
        'pluie_mm',
        'proba_pluie'
    ];

    protected $casts = [
        'timestamp' => 'datetime',
        't_c' => 'decimal:2',
        'hr_pct' => 'decimal:2',
        'vent_ms' => 'decimal:2',
        'pluie_mm' => 'decimal:2',
        'proba_pluie' => 'decimal:2',
    ];
}
