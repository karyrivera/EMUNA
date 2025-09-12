<?php

namespace App\Filament\Resources\Clientes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Schemas\Schema;

class ClienteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->required(),
                TextInput::make('no_proveedor')
                    ->required(),
                TextInput::make('comprador')
                    ->required(),
                FileUpload::make('logo')
                            ->disk('public')
                            ->label('logo')
                            ->visibility('public')
                            ->preserveFilenames()
                            ->maxSize(1024) // 1MB
                            ->acceptedFileTypes(['image/*'])
                            ->required()
                            ->columnSpanFull(),
                TextInput::make('etiquetas')
                            ->columnSpanFull(),
            ]);
    }
}
