<?php

namespace App\Filament\Resources\Stations\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nom')
                    ->label('Nom')
                    ->searchable(),

                TextColumn::make('capteur.deviceName')
                    ->label('Capteur')
                    ->searchable()
                    ->sortable()
                    ->placeholder('Aucun')
                    ->toggleable(),

                TextColumn::make('sousZone.nom')
                    ->label('Sous-zone')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('lat')
                    ->label('Latitude')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('long')
                    ->label('Longitude')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('type')
                    ->label('Type')
                    ->searchable(),

                TextColumn::make('debit')
                    ->label('Débit')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('uniformite')
                    ->label('Uniformité')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('RU_mm')
                    ->label('RU (mm)')
                    ->numeric()
                    ->sortable(),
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
