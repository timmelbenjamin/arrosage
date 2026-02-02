<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Mesure;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class TempHumidityChart extends ChartWidget
{
    public ?Model $record = null;

    public function getHeading(): ?string
    {
        return $this->record
            ? "Moyennes horaires : {$this->record->nom}"
            : "Moyennes horaires (Global)";
    }

    protected ?string $maxHeight = '300px';
    protected static bool $isDiscovered = false;

    protected function getData(): array
    {
        $data = Mesure::where('created_at', '>=', now()->subDay(7))
            ->when($this->record, function ($query) {
                $query->whereHas('capteur', function ($q) {
                    $q->where('id_sous_zone', $this->record->id);
                });
            })
            ->select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m-%d %H:00:00") as hour'),
                DB::raw('AVG(temp_c) as avg_temp'),
                DB::raw('AVG(hr_pct) as avg_hum')
            )
            ->groupBy('hour')
            ->orderBy('hour', 'asc')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Température (°C)',
                    'data' => $data->pluck('avg_temp')->map(fn($v) => round($v, 1))->toArray(),
                    'borderColor' => '#ef4444',
                    'backgroundColor' => '#ef444433',
                    'fill' => 'start',
                    'tension' => 0.4,
                ],
                [
                    'label' => 'Humidité (%)',
                    'data' => $data->pluck('avg_hum')->map(fn($v) => round($v, 1))->toArray(),
                    'borderColor' => '#3b82f6',
                    'yAxisID' => 'y1',
                    'tension' => 0.4,
                ],
            ],
            'labels' => $data->pluck('hour')->map(fn($h) => \Carbon\Carbon::parse($h)->format('H:i'))->toArray(),
        ];
    }

    protected function getType(): string { return 'line'; }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => ['type' => 'linear', 'display' => true, 'position' => 'left', 'title' => ['display' => true, 'text' => '°C']],
                'y1' => ['type' => 'linear', 'display' => true, 'position' => 'right', 'title' => ['display' => true, 'text' => '%'], 'grid' => ['drawOnChartArea' => false]],
            ],
        ];
    }
}
