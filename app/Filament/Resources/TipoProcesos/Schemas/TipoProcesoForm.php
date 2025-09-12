<?php

namespace App\Filament\Resources\TipoProcesos\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TipoProcesoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->required(),
                TextInput::make('pieza')
                    ->required(),
            ]);
    }
}
