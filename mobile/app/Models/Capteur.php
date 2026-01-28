<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Capteur extends Model
{
    // On précise le nom de la table créée par ton script SQL
    protected $table = 'capteurs';

    // Comme ton script Node gère les insertions, on peut désactiver les timestamps Laravel si tu n'as pas de colonnes created_at/updated_at
    public $timestamps = false;

    protected $fillable = ['deviceName', 'bat', 'temp', 'hum', 'conduct', 'latitude', 'longitude', 'time'];
}
