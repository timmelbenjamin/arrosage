<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SousZone extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_zone',
        'nom',
        'type_espace',
        'surface_m2',
        'seuil_bas',
        'seuil_haut',
        'kc_class',
        'image',
        'position'
    ];

    protected $casts = [
        'position' => 'array', 
    ];

    public function zone()
    {
        return $this->belongsTo(Zone::class, 'id_zone');
    }

    public function stations()
    {
        return $this->hasMany(Station::class, 'sous_zones_id');
    }

    public static function getKcValue(string $type): float
    {
        return match ($type) {
            'PELOUSE'    => 1.0,
            'FLORAL'     => 1.2,
            'ARBRE'      => 0.75,
            default      => 1.0,
        };
    }
}
