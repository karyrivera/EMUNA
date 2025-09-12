<?php

namespace App\Filament\Resources\Tallas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TallaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
               TextInput::make('nombre')
                    ->label('Talla')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('XXL, 32, 40, etc...'),
            ]);
    }
}
