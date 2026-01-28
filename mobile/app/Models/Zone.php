<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Zone extends Model
{
    use HasFactory;

    /**
     * Les champs que l'on autorise à remplir via Zone::create()
     */
    protected $fillable = [
        'nom',
        'image',
        'position',
    ];

    /**
     * Les conversions automatiques de types.
     * Très important : cela dit à Laravel de traiter la colonne 'position'
     * comme un tableau (array) et non comme une simple chaîne de texte.
     */
    protected $casts = [
        'position' => 'array',
    ];

    /**
     * (Optionnel pour plus tard)
     * Si tu crées une table 'sous_zones', tu pourras ajouter la relation ici :
     */

    public function sousZones()
    {
        return $this->hasMany(SousZone::class, 'id_zone');
    }
}
