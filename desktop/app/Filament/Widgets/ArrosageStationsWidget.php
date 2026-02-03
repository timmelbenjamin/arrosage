<?php

namespace App\Filament\Widgets;

use App\Models\BilanHydrique;
use Carbon\Traits\Timestamp;
use Filament\Notifications\Notification;
use Filament\Widgets\Widget;

class ArrosageStationsWidget extends Widget
{
    protected string $view = 'filament.widgets.arrosage-stations-widget';
    protected int | string | array $columnSpan = 'full';


    // Tableau pour stocker les IDs des stations en cours d'arrosage
    public array $runningStations = [];

    public function toggleArrosage($id)
    {
        // Si l'ID est déjà dans la liste, on l'enlève (STOP)
        if (in_array($id, $this->runningStations)) {
            // On retire l'ID du tableau
            $this->runningStations = array_diff($this->runningStations, [$id]);

            // CORRECTION ICI : utilisation de info() au lieu de gray()
            Notification::make()
                ->title('Arrosage arrêté')
                ->body("La station a été mise à l'arrêt.")
                ->info()
                ->send();
        }
        // Sinon, on l'ajoute (PLAY)
        else {
            // On ajoute l'ID au tableau
            $this->runningStations[] = $id;

            Notification::make()
                ->title('Arrosage lancé')
                ->body("Démarrage immédiat.")
                ->warning() // Orange (couleur Filament par défaut)
                ->send();
        }
    }

    protected function getViewData(): array
    {
        return [
            'records' => BilanHydrique::query()
                ->where('decision', 'arrosage')
                ->with(['station.sousZone'])
                ->latest('created_at')
                ->whereDate('timestamp', today())
                ->get(),
        ];
    }
}
