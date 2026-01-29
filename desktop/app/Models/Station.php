<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\SousZone;

class Station extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'sous_zones_id',
        'lat',
        'long',
        'type',
        'debit',
        'uniformite',
        'RU_mm',
        'id_capteur'
    ];

    protected $casts = [
        'lat' => 'decimal:7',
        'long' => 'decimal:7',
        'debit' => 'decimal:2',
        'uniformite' => 'decimal:2',
        'RU_mm' => 'decimal:2',
    ];

    public function sousZone()
    {
        return $this->belongsTo(SousZone::class, 'sous_zones_id');
    }

    public function bilanHydriques()
    {
        return $this->hasMany(BilanHydrique::class, 'stations_id');
    }

    public function stationMesures()
    {
        return $this->hasMany(StationMesure::class, 'id_station');
    }

    public function capteur()
    {
        return $this->belongsTo(\App\Models\Capteur::class, 'id_capteur');
    }
}
