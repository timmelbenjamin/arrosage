<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Zone;
use App\Models\Capteur;
use BackedEnum; // On ajoute cet import pour le type d'union

class Carte extends Page
{
    // On utilise exactement la signature attendue par la classe parente
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-map';

    protected string $view = 'filament.pages.carte';

    protected function getViewData(): array
    {
        return [
            'zones' => Zone::with(['sousZones.stations'])->get()->map(function ($zone) {
                return [
                    'id' => $zone->id,
                    'nom' => $zone->nom,
                    'position' => $zone->position,
                    'sous_zones' => $zone->sousZones->map(function ($sub) {
                        return [
                            'id' => $sub->id,
                            'nom' => $sub->nom,
                            'position' => $sub->position,
                            'stations' => $sub->stations->map(function ($st) {
                                return [
                                    'id' => $st->id,
                                    'lat' => $st->lat,
                                    'long' => $st->long,
                                ];
                            }),
                        ];
                    }),
                ];
            }),
            'capteurs' => Capteur::all(),
        ];
    }
}
