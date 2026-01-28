<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StationMesure extends Model
{
    use HasFactory;

    protected $table = 'station_mesures';

    protected $fillable = [
        'id_station',
        'id_mesures',
    ];

    public function station()
    {
        return $this->belongsTo(Station::class, 'id_station');
    }

    public function mesure()
    {
        return $this->belongsTo(Mesure::class, 'id_mesures');
    }
}
