<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Zone;
use BackedEnum;
use Filament\Support\Icons\Heroicon;

class Carte extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected string $view = 'filament.pages.carte';

    protected function getViewData(): array
    {
        return [
            'zones' => Zone::with('sousZones')->get()->map(function ($zone) {
                return [
                    'id' => $zone->id,
                    'nom' => $zone->nom,
                    'position' => $zone->position,
                    'sous_zones' => $zone->sousZones->map(function ($sub) {
                        return [
                            'id' => $sub->id,
                            'nom' => $sub->nom,
                            'position' => $sub->position,
                        ];
                    })->toArray(),
                ];
            }),
        ];
    }
}
