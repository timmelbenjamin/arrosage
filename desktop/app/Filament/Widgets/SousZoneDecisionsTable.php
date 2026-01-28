<?php

namespace App\Filament\Widgets;

use App\Models\BilanHydrique;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Model;

class SousZoneDecisionsTable extends BaseWidget
{
    // Reçoit la Sous-Zone actuelle
    public ?Model $record = null;

    protected static ?string $heading = 'Bilan hydrique et décisions d\'arrosage';

    protected int | string | array $columnSpan = 'full';

    protected static bool $isDiscovered = false;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                // On filtre les bilans par la sous-zone actuelle
                BilanHydrique::query()
                    ->when($this->record, function ($query) {
                        $query->where('sous_zones_id', $this->record->id);
                    })
                    ->latest('created_at')
            )
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('etc_mm')
                    ->label('ETc (mm)')
                    ->numeric(decimalPlaces: 1)
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('pluie_eff_mm')
                    ->label('Pluie eff. (mm)')
                    ->numeric(decimalPlaces: 1)
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('stock_mm')
                    ->label('Stock (mm)')
                    ->numeric(decimalPlaces: 1)
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('decision')
                    ->label('Décision')
                    ->badge()
                    ->color(fn (string $state): string => match (strtoupper($state)) {
                        'ARROSER' => 'info',
                        'NE PAS ARROSER' => 'danger',
                        'REPORTER' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state) => strtoupper($state)),

                Tables\Columns\TextColumn::make('volume')
                    ->label('Volume (L)')
                    ->numeric(decimalPlaces: 0)
                    ->suffix(' L')
                    ->alignRight(),
            ])
            ->paginated([5, 10]);
    }
}
