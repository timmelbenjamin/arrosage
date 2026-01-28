<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Zone extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'image',
        'position',
    ];

    protected $casts = [
        'position' => 'array',
    ];

    public function sousZones()
    {
        return $this->hasMany(SousZone::class, 'id_zone', 'id');
    }
}
