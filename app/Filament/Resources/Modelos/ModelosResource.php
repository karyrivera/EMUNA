<?php

namespace App\Filament\Resources\Modelos;

use App\Filament\Resources\Modelos\Pages\CreateModelos;
use App\Filament\Resources\Modelos\Pages\EditModelos;
use App\Filament\Resources\Modelos\Pages\ListModelos;
use App\Filament\Resources\Modelos\Pages\ViewModelos;
use App\Filament\Resources\Modelos\Schemas\ModelosForm;
use App\Filament\Resources\Modelos\Schemas\ModelosInfolist;
use App\Filament\Resources\Modelos\Tables\ModelosTable;
use App\Models\Modelo;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use Filament\Infolists\Components\Section;

class ModelosResource extends Resource
{
    protected static ?string $model = Modelo::class;

    protected static ?string $navigationLabel = 'Modelos';
    protected static ?string $modelLabel = 'Modelo';
    protected static ?string $pluralModelLabel = 'Modelos';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::BookOpen;
    protected static string | UnitEnum | null $navigationGroup = 'Modelos';

    protected static ?string $recordTitleAttribute = 'Modelos';

    public static function form(Schema $schema): Schema
    {
        return ModelosForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ModelosInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ModelosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListModelos::route('/'),
            'create' => CreateModelos::route('/create'),
            'view' => ViewModelos::route('/{record}'),
            'edit' => EditModelos::route('/{record}/edit'),
        ];
    }
}
