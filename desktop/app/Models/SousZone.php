<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SousZone extends Model
{
    use HasFactory;

    protected $table = 'sous_zones';

    protected $fillable = [
        'id_zone',
        'nom',
        'type_espace',
        'surface_m2',
        'kc_class',
        'seuil_bas',
        'seuil_haut',
        'image',
        'position'
    ];

    protected $casts = [
        'surface_m2' => 'decimal:2',
        'kc_class' => 'decimal:2',
        'seuil_bas' => 'decimal:2',
        'seuil_haut' => 'decimal:2',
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

    public function bilanHydriques()
    {
        return $this->hasMany(BilanHydrique::class, 'sous_zones_id');
    }
}
