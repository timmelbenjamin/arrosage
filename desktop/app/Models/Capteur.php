<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Capteur extends Model
{
    use HasFactory;

    protected $table = 'capteurs';

    protected $fillable = [
        'id_sous_zone',
        'deviceName',
        'bat',
        'latitude',
        'longitude',
        'temp',
        'hum',
        'conduct',
        'time'
    ];

    protected $casts = [
        'bat' => 'decimal:2',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'temp' => 'decimal:2',
        'hum' => 'decimal:2',
        'conduct' => 'decimal:2',
        'time' => 'datetime',
    ];

    public function sousZone()
    {
        return $this->belongsTo(SousZone::class, 'id_sous_zone');
    }

    public function mesures()
    {
        return $this->hasMany(Mesure::class, 'id_capteurs');
    }
}
