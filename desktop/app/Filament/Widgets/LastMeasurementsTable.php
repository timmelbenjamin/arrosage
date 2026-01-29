<?php

namespace App\Filament\Widgets;

use App\Models\Mesure;
use App\Models\Capteur;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class LastMeasurementsTable extends BaseWidget
{
    public ?Model $record = null;

    protected static ?string $heading = '2 dernières mesures par capteur';
    protected ?string $maxHeight = '300px';
    protected static bool $isDiscovered = false;

    public function table(Table $table): Table
{
    return $table
        ->query(
            Mesure::query()
                ->whereIn('id', function ($query) {
                    $query->select('id')
                        ->from(DB::raw("(SELECT id, ROW_NUMBER() OVER (PARTITION BY id_capteurs ORDER BY created_at DESC) as row_num FROM mesures) as sub"))
                        ->where('row_num', '<=', 2);
                })
                ->when($this->record, function ($query) {
                    // Filtrage par sous-zone via le capteur
                    $query->whereHas('capteur', function ($q) {
                        $q->where('id_sous_zone', $this->record->id);
                    });
                })
        )
        ->columns([
            Tables\Columns\TextColumn::make('created_at')
                ->label('Date/Heure')
                ->dateTime('d/m/Y H:i')
                ->sortable(),
            Tables\Columns\TextColumn::make('capteur.deviceName')
                ->label('Capteur')
                ->badge(),
            Tables\Columns\TextColumn::make('temp_c')
                ->label('Température')
                ->suffix(' °C')
                ->numeric(decimalPlaces: 1)
                ->color('danger'),
            Tables\Columns\TextColumn::make('hr_pct')
                ->label('Humidité')
                ->suffix(' %')
                ->numeric(decimalPlaces: 1)
                ->color('info'),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('id_capteurs')
                ->label('Capteur')
                ->options(fn() => Capteur::pluck('deviceName', 'id'))
        ])
        ->paginated(false);
}
}
