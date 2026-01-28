<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mesure extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_capteurs',
        'timestamp',
        'temp_c',
        'hr_pct'
    ];

    protected $casts = [
        'timestamp' => 'datetime',
        'temp_c' => 'decimal:2',
        'hr_pct' => 'decimal:2',
    ];

    public function capteur()
    {
        return $this->belongsTo(Capteur::class, 'id_capteurs');
    }

    public function stationMesures()
    {
        return $this->hasMany(StationMesure::class, 'id_mesures');
    }
}
