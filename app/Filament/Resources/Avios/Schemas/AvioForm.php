<?php

namespace App\Filament\Resources\Avios\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;

class AvioForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->required(),
                Select::make('proveedor_id')
                    ->label('Proveedor')
                    ->searchable()
                    ->preload()
                    ->relationship('proveedor', 'nombre')
                    ->required(),
                Textarea::make('descripcion')
                    ->columnSpanFull(),
                TextInput::make('precio')
                    ->required(),
            ]);
    }
}
