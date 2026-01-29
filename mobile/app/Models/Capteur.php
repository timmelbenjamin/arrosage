<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Capteur extends Model
{
    protected $table = 'capteurs';

    public $timestamps = false;

    protected $fillable = ['deviceName', 'bat', 'temp', 'hum', 'conduct', 'latitude', 'longitude', 'time'];

    public function sousZone()
    {
        return $this->belongsTo(SousZone::class, 'id_sous_zone');
    }

    public function stations()
{
    return $this->hasMany(Station::class, 'id_capteur');
}
}
