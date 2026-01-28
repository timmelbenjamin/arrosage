<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Filament\Widgets\WeatherChart;
use App\Filament\Widgets\WaterLevelChart;
use App\Filament\Widgets\TempHumidityChart;
use BackedEnum;
use Filament\Support\Icons\Heroicon;

class Statistiques extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|null $navigationLabel = 'Statistiques';

    protected static string|null $title = 'Statistiques';

    public function getHeaderWidgets(): array
    {
        return [
            WeatherChart::class,
            TempHumidityChart::class,
            WaterLevelChart::class,
        ];
    }

    public function getColumns(): int | string | array
    {
        return 2;
    }
}
