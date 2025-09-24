<?php

namespace App\Filament\Resources\Telas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TelasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nombre')
                    ->searchable(),
                TextColumn::make('proveedor.nombre')
                    ->searchable(),
                TextColumn::make('color.nombre')
                    ->searchable(),
                TextColumn::make('composicion')
                    ->searchable(),
                TextColumn::make('ancho')
                    ->searchable(),
                    TextColumn::make('precio')
                    ->searchable(),
                
                TextColumn::make('peso')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('rendimiento')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                ->slideOver()
                ->icon('heroicon-o-pencil-square')
                ->iconButton()
                ->size('md')
                ->color('primary'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
