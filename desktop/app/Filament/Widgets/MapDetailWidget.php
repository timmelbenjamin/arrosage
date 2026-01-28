<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Database\Eloquent\Model;

class MapDetailWidget extends Widget
{
    protected string $view = 'filament.widgets.map-detail-widget';
    public ?Model $record = null;
    protected static bool $isDiscovered = false;

    protected function getViewData(): array
    {
        // On force le décodage si c'est du JSON string, sinon on garde le tableau
        $pos = $this->record->position;
        $points = is_string($pos) ? json_decode($pos, true) : $pos;

        return [
            'points' => $points ?? [],
            'nom' => $this->record->nom ?? 'Zone',
        ];
    }
}
