<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Station extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés en masse.
     * On y retrouve tes champs techniques : débit, uniformité, RU, etc.
     */
    protected $fillable = [
        'nom',
        'sous-zone_id', // Note le tiret conforme à ta bdd
        'lat',
        'long',
        'type',
        'debit',
        'uniformite',
        'RU_mm',
    ];

    /**
     * Relation avec la Sous-Zone.
     * Une station appartient à une seule sous-zone.
     */
    public function sousZone()
    {
        // On précise la clé étrangère car elle contient un tiret
        return $this->belongsTo(SousZone::class, 'sous-zone_id');
    }

    /**
     * Optionnel : Casts pour garantir que les valeurs numériques
     * restent des nombres (float/int) et non des chaînes de caractères.
     */
    protected $casts = [
        'lat' => 'double',
        'long' => 'double',
        'debit' => 'float',
        'uniformite' => 'float',
        'RU_mm' => 'float',
    ];
}
