<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\BilanHydrique;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class WaterLevelChart extends ChartWidget
{
    public ?Model $record = null;

    public function getHeading(): ?string
    {
        return $this->record
            ? "Stock d'eau moyen (7j) : {$this->record->nom}"
            : "Moyenne quotidienne du stock d'eau";
    }

    protected static bool $isDiscovered = false;

    protected function getData(): array
    {
        $data = BilanHydrique::where('timestamp', '>=', now()->subDays(7))
            ->when($this->record, function ($query) {
                // IMPORTANT : Vérifie si tu as renommé cette colonne en 'id_sous_zone'
                // comme dans ta table capteurs. Si oui, utilise 'id_sous_zone' ici :
                $query->where('sous_zones_id', $this->record->id);
            })
            ->select(
                DB::raw('DATE_FORMAT(timestamp, "%Y-%m-%d") as date'),
                DB::raw('AVG(stock_mm) as avg_stock')
            )
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Stock moyen (mm)',
                    'data' => $data->pluck('avg_stock')->map(fn($v) => round($v, 1))->toArray(),
                    'backgroundColor' => '#77b5fe',
                    'borderRadius' => 4,
                ],
            ],
            'labels' => $data->pluck('date')->map(function($d) {
                return strtoupper(\Carbon\Carbon::parse($d)->isoFormat('ddd D'));
            })->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => ['display' => false]
            ],
            'scales' => [
                'y' => [
                    'display' => false,
                    'grid' => ['display' => false]
                ],
                'x' => [
                    'grid' => ['display' => false]
                ],
            ],
        ];
    }
}
