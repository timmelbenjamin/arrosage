<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Station extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'sous_zones_id', 
        'id_capteur',
        'lat',
        'long',
        'type',
        'debit',
        'uniformite',
        'RU_mm',
    ];


    public function sousZone()
    {
        return $this->belongsTo(SousZone::class, 'sous_zones_id');
    }

    public function capteur()
{
    return $this->belongsTo(Capteur::class, 'id_capteur');
}

    protected $casts = [
        'lat' => 'double',
        'long' => 'double',
        'debit' => 'float',
        'uniformite' => 'float',
        'RU_mm' => 'float',
    ];

    public static function getSpecsByType(string $type): array
{
    return match ($type) {
        'goutte à goutte' => [
            'debit'      => 2.5,
            'uniformite' => 95,
            'RU_mm'      => 10,
        ],
        'à flot' => [
            'debit'      => 1200,
            'uniformite' => 60,
            'RU_mm'      => 40,
        ],
        default => [
            'debit'      => 0,
            'uniformite' => 0,
            'RU_mm'      => 0,
        ]
    };
}
}
