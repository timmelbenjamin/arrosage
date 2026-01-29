<?php

namespace App\Filament\Resources\Capteurs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CapteursTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('deviceName')
                    ->label('Nom du capteur')
                    ->searchable(),

                TextColumn::make('sousZone.nom')
                    ->label('Sous-zone')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('latitude')
                    ->label('Latitude')
                    ->searchable(),

                TextColumn::make('longitude')
                    ->label('Longitude')
                    ->searchable(),

                TextColumn::make('bat')
                    ->label('Batterie')
                    ->searchable(),

                TextColumn::make('temp')
                    ->label('Température')
                    ->searchable(),

                TextColumn::make('hum')
                    ->label('Humidité')
                    ->searchable(),

                TextColumn::make('conduct')
                    ->label('Conductivité')
                    ->searchable(),

                TextColumn::make('time')
                    ->label('Horodatage')
                    ->dateTime()
                    ->searchable(),

            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
