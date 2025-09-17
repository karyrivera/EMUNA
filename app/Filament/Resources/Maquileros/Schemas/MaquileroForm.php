<?php

namespace App\Filament\Resources\Maquileros\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\DatePicker;

class MaquileroForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->required(),
                TextInput::make('capacidad_minima')
                    ->numeric()
                    ->required(),
                TextInput::make('capacidad_maxima')
                ->numeric()
                    ->required(),
                TextInput::make('tiempo_estimado_entrega')
                    ->label('Tempo Estimado de Entrega (días)')
                    ->numeric()
                    ->required(),
                TextInput::make('tipo_mercancia')
                    ->required(),
                DatePicker::make('fecha_pedido')
                    ->required(),   
                DatePicker::make('fecha_entrega')
                    ->required(),
            ]);
    }
}
