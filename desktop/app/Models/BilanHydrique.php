<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BilanHydrique extends Model
{
    use HasFactory;

    protected $table = 'bilan_hydrique';

    protected $fillable = [
        'sous_zones_id',
        'stations_id',
        'timestamp',
        'etc_mm',
        'pluie_eff_mm',
        'stock_mm',
        'decision',
        'volume'
    ];

    protected $casts = [
        'timestamp' => 'datetime',
        'etc_mm' => 'decimal:2',
        'pluie_eff_mm' => 'decimal:2',
        'stock_mm' => 'decimal:2',
        'volume' => 'decimal:2',
    ];

    public function sousZone()
    {
        return $this->belongsTo(SousZone::class, 'sous_zones_id');
    }

    public function station()
    {
        return $this->belongsTo(Station::class, 'stations_id');
    }
}
