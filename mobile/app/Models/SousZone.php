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
        'position' => 'array', // Indispensable pour Leaflet
    ];

    // Relation inverse : une sous-zone appartient à une zone
    public function zone()
    {
        return $this->belongsTo(Zone::class, 'id_zone');
    }

    public function stations()
    {
        return $this->hasMany(Station::class, 'sous-zone_id');
    }
}
