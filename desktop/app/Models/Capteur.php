<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Capteur extends Model
{
    use HasFactory;

    protected $table = 'capteurs';

    protected $fillable = [
        'id_station',
        'id_sous_zone',
        'nom',
        'bat',
        'lat',
        'long'
    ];

    public function station()
    {
        return $this->belongsTo(Station::class, 'id_station');
    }

    public function sousZone()
    {
        return $this->belongsTo(SousZone::class, 'id_sous_zone');
    }

    public function mesures()
    {
        return $this->hasMany(Mesure::class, 'id_capteur');
    }
}
