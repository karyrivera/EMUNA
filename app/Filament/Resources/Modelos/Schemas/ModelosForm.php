<?php

namespace App\Filament\Resources\Modelos\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Field;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Repeater;
use App\Models\Color;
use App\Models\Tela;
use App\Models\Proveedor;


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
                        Select::make('tipo')
                            ->required()
                            ->options([
                                'Resurtible' => 'Resurtible',
                                'Planeacion' => 'Planeación',
                                'Otb' => 'Otb',
                            ]),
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
                        TextInput::make('cantidad_telas')
                            ->numeric()
                            ->live()
                            ->minValue(1)
                            ->afterStateUpdated(function ($state, $set, $get) {
                                $cantidad = (int) ($state ?: 0);
                                $items = $get('modeloTelaTallas') ?? [];
                                $actual = count($items);
                                if ($cantidad > $actual) {
                                    for ($i = 0; $i < ($cantidad - $actual); $i++) {
                                        $items[] = [];
                                    }
                                } elseif ($cantidad < $actual) {
                                    $items = array_slice($items, 0, $cantidad);
                                }
                                $set('modeloTelaTallas', $items);
                            }),
                ])->columns(4),
                Section::make('Imágen del modelo')
                    ->columnSpan(2)
                    ->schema([  
                        FileUpload::make('foto')
                        ->disk('public')
                        ->label('foto')
                        ->visibility('public')
                        ->preserveFilenames()
                        ->maxSize(1024) // 1MB
                        ->acceptedFileTypes(['image/*'])
                        ->required()
                        ->columnSpanFull(),
                ]) ,
                Section::make('Informacion de tallas')
                 ->columnSpan(2)
                    ->schema([
                        Repeater::make('modeloTelaTallas')
                            ->relationship()
                            ->columns(3)
                            ->cloneable()

                            ->reorderable(false)
                            ->addable(false)
                            ->schema([
                                Select::make('tela_id')
                                    ->label('Tela')
                                    ->searchable()
                                    ->preload()
                                    ->multiple()
                                    ->relationship('tela', 'nombre')
                                    ->columnSpan(1),
                                Select::make('talla_id')
                                    ->label('Talla')
                                    ->searchable()
                                    ->preload()
                                    ->multiple()
                                    ->relationship('talla', 'nombre')
                                    ->columnSpan(1),
                            ]) ,
                ])->columns(1),  
               
                Section::make('Variantes del modelo')
                    ->columnSpan(2)
                    ->extraAttributes(['class' => 'text-xs'])
                    ->schema([
                        Repeater::make('variantes')
                            ->relationship('variantes')
                            ->defaultItems(1)
                            ->itemLabel(fn ($state, $uuid, $index) => 'Variante ' . ($index + 1))
                            ->live()
                            ->schema([
                                        Repeater::make('telas')
                                            ->relationship('telas')
                                            ->columns(8)
                                            ->defaultItems(3)
                                            ->itemLabel(fn ($state, $uuid, $index) => ['Tela A','Tela B','Tela C'][$index] ?? 'Tela')
                                            ->schema([
                                        Select::make('tela_id')
                                            ->label('Tipo de tela')
                                            ->required()
                                            ->searchable()
                                            ->preload()
                                            ->options(fn () => \App\Models\Tela::query()->orderBy('nombre')->pluck('nombre', 'id')->toArray())
                                            ->live()
                                            ->afterStateUpdated(function ($state, $set) {
                                                if (!$state) {
                                                    $set('nombre_tela', null);
                                                    $set('color_id', null);
                                                    $set('proveedor_id', null);
                                                    $set('ancho', null);
                                                    $set('composicion', null);
                                                    $set('rendimiento', null);
                                                    return;
                                                }
                                                $tela = \App\Models\Tela::find($state);
                                                if (!$tela) {
                                                    return;
                                                }
                                                $set('nombre_tela', $tela->nombre);
                                                $set('color_id', $tela->color_id);
                                                $set('proveedor_id', $tela->proveedor_id);
                                                $set('ancho', $tela->ancho);
                                                $set('composicion', $tela->composicion);
                                                $set('rendimiento', $tela->rendimiento);
                                            })
                                            ->extraAttributes(['class' => 'text-xs']),
                                        TextInput::make('nombre_tela')
                                            ->label('Nombre de tela')
                                            ->disabled()
                                            ->dehydrated(true)
                                            ->extraInputAttributes(['class' => 'text-xs']),
                                        Select::make('color_id')
                                            ->label('Color')
                                            ->required()
                                            ->searchable()
                                            ->preload()
                                            ->options(function ($get) {
                                                $telaId = $get('tela_id');
                                                if (!$telaId) {
                                                    return \App\Models\Color::query()->orderBy('nombre')->pluck('nombre', 'id')->toArray();
                                                }
                                                $tela = \App\Models\Tela::find($telaId);
                                                if (!$tela || !$tela->color_id) {
                                                    return [];
                                                }
                                                $color = \App\Models\Color::find($tela->color_id);
                                                return $color ? [$color->id => $color->nombre] : [];
                                            })
                                            ->native(false)
                                            ->extraAttributes(['class' => 'text-xs']),
                                        Select::make('proveedor_id')
                                            ->label('Proveedor')
                                            ->required()
                                            ->searchable()
                                            ->preload()
                                            ->options(function ($get) {
                                                $telaId = $get('tela_id');
                                                if (!$telaId) {
                                                    return \App\Models\Proveedor::query()->orderBy('nombre')->pluck('nombre', 'id')->toArray();
                                                }
                                                $tela = \App\Models\Tela::find($telaId);
                                                if (!$tela || !$tela->proveedor_id) {
                                                    return [];
                                                }
                                                $prov = \App\Models\Proveedor::find($tela->proveedor_id);
                                                return $prov ? [$prov->id => $prov->nombre] : [];
                                            })
                                            ->native(false)
                                            ->extraAttributes(['class' => 'text-xs']),
                                        TextInput::make('consumo')
                                            ->label('Consumo (mts)')
                                            ->numeric()
                                            ->minValue(0)
                                            ->required()
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function ($get, $set) {
                                                $precio = (float) ($get('precio') ?? 0);
                                                $consumo = (float) ($get('consumo') ?? 0);
                                                $set('subtotal', $precio * $consumo);
                                            })
                                            ->extraInputAttributes(['class' => 'text-xs']),
                                        TextInput::make('aprovechamiento')
                                            ->label('Aprovechamiento')
                                            ->maxLength(255)
                                            ->extraInputAttributes(['class' => 'text-xs']),
                                        TextInput::make('ancho')
                                            ->label('Ancho teórico')
                                            ->disabled()
                                            ->dehydrated(true)
                                            ->extraInputAttributes(['class' => 'text-xs']),
                                        TextInput::make('tolerancia')
                                            ->label('Tolerancia')
                                            ->maxLength(255)
                                            ->extraInputAttributes(['class' => 'text-xs']),
                                        TextInput::make('medida')
                                            ->label('Unidad de medida')
                                            ->maxLength(50)
                                            ->extraInputAttributes(['class' => 'text-xs']),
                                        TextInput::make('rendimiento')
                                            ->label('Rendimiento')
                                            ->disabled()
                                            ->dehydrated(true)
                                            ->extraInputAttributes(['class' => 'text-xs']),
                                        TextInput::make('composicion')
                                            ->label('Composición')
                                            ->disabled()
                                            ->dehydrated(true)
                                            ->extraInputAttributes(['class' => 'text-xs']),
                                        TextInput::make('precio')
                                            ->label('Precio')
                                            ->numeric()
                                            ->minValue(0)
                                            ->required()
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function ($get, $set) {
                                                $precio = (float) ($get('precio') ?? 0);
                                                $consumo = (float) ($get('consumo') ?? 0);
                                                $set('subtotal', $precio * $consumo);
                                            })
                                            ->extraInputAttributes(['class' => 'text-xs']),
                                        TextInput::make('subtotal')
                                            ->label('Subtotal')
                                            ->disabled()
                                            ->dehydrated(true)
                                            ->extraInputAttributes(['class' => 'text-xs']),
                                        TextInput::make('materia_prima')
                                            ->label('Materia prima necesaria')
                                            ->maxLength(255)
                                            ->extraInputAttributes(['class' => 'text-xs']),
                                            ]),
                                      
                            ]),
                    ]),
            ])
            ->columns(1);

    }
}


    