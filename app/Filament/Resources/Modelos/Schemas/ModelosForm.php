<?php

namespace App\Filament\Resources\Modelos\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Field;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Repeater;

class ModelosForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informacion del modelo')
                ->columnSpan(2)
                ->schema([
                        TextInput::make('sku')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('nombre')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('tipo')
                            ->required()
                            ->maxLength(255),
                        Select::make('cliente_id')
                            ->label('Cliente')
                            ->searchable()
                            ->preload()
                            ->relationship('cliente', 'nombre')
                            ->required(),
                        TextInput::make('marca')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('compradora')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('molde')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('descripcion')
                            ->maxLength(65535),
                        Select::make('color_id')
                            ->label('Color')
                            ->searchable()
                            ->preload()
                            ->relationship('color', 'nombre'),
                        Select::make('proveerod_id')
                            ->label('Proveedor')
                            ->searchable()
                            ->preload()
                            ->relationship('proveedor', 'nombre'),
                        TextInput::make('mts')
                            ->numeric(),
                        TextInput::make('kgs')
                            ->numeric(),
                        TextInput::make('precio_max_estampado')
                            ->numeric(),
                        TextInput::make('precio_max_maquila')
                            ->numeric(),
                ])->columns(4),
                   
                Section::make('Informacion del modelo')
                    ->columnSpan(1)
                    ->schema([
                        Select::make('tela_id')
                            ->label('Tela')
                            ->searchable()
                            ->preload()
                            ->multiple()
                            ->relationship('tela', 'nombre'),
                        Select::make('talla_id')
                            ->label('Talla')
                            ->searchable()
                            ->preload()
                            ->multiple()
                            ->relationship('talla', 'nombre'),
                            
                    ]) ,  
                Section::make('Informacion del modelo')
                    ->columnSpan(1)
                    ->schema([  
                        FileUpload::make('foto')
                        ->disk('public/modelos')
                        ->label('foto')
                        ->visibility('public')
                        ->preserveFilenames()
                        ->maxSize(1024) // 1MB
                        ->acceptedFileTypes(['image/*'])
                        ->required()
                        ->columnSpanFull(),
                    ]) ,
                    
            ]);
    }
}


    