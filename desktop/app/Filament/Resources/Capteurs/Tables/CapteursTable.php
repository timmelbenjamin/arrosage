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
                TextColumn::make('nom')
                    ->label('Nom')
                    ->searchable(),

                TextColumn::make('station.nom')
                    ->label('Station')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('lat')
                    ->label('Lattitude')
                    ->searchable(),

                TextColumn::make('long')
                    ->label('Longitude')
                    ->searchable(),

                TextColumn::make('bat')
                    ->label('Batterie')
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
