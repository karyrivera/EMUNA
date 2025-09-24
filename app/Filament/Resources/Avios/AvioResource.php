<?php

namespace App\Filament\Resources\Avios;

use App\Filament\Resources\Avios\Pages\CreateAvio;
use App\Filament\Resources\Avios\Pages\EditAvio;
use App\Filament\Resources\Avios\Pages\ListAvios;
use App\Filament\Resources\Avios\Pages\ViewAvio;
use App\Filament\Resources\Avios\Schemas\AvioForm;
use App\Filament\Resources\Avios\Schemas\AvioInfolist;
use App\Filament\Resources\Avios\Tables\AviosTable;
use App\Models\Avio;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AvioResource extends Resource
{
    protected static ?string $model = Avio::class;
    protected static ?string $navigationLabel = 'Avios';
    protected static ?string $modelLabel = 'Avio';
    protected static ?string $pluralModelLabel = 'Avios';
   protected static string | UnitEnum | null $navigationGroup = 'Catalogos';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::ArrowDownOnSquareStack;
    
    
    protected static ?string $recordTitleAttribute = 'Avio';

    public static function form(Schema $schema): Schema
    {
        return AvioForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AvioInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AviosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAvios::route('/'),
            'create' => CreateAvio::route('/create'),
            'view' => ViewAvio::route('/{record}'),
           // 'edit' => EditAvio::route('/{record}/edit'),
        ];
    }
}
