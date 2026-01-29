<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Database\Eloquent\Model;

class MapDetailWidget extends Widget
{
    // Empêche Filament de traiter ce widget comme une page autonome
    protected static bool $isDiscovered = false;

    protected string $view = 'filament.widgets.map-detail-widget';

    // Le record est injecté via getHeaderWidgetsData de la page parente
    public ?Model $record = null;

    protected ?string $maxHeight = '300px';

    protected function getViewData(): array
    {
        // On récupère la position JSON du record (SousZone)
        $pos = $this->record?->position;
        $points = is_string($pos) ? json_decode($pos, true) : $pos;

        return [
            'points' => $points ?? [],
            'nom' => $this->record?->nom ?? 'Zone sans nom',
        ];
    }
}
