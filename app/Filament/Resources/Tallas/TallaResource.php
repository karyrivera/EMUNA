<?php

namespace App\Filament\Resources\Tallas;

use App\Filament\Resources\Tallas\Pages\CreateTalla;
use App\Filament\Resources\Tallas\Pages\EditTalla;
use App\Filament\Resources\Tallas\Pages\ListTallas;
use App\Filament\Resources\Tallas\Pages\ViewTalla;
use App\Filament\Resources\Tallas\Schemas\TallaForm;
use App\Filament\Resources\Tallas\Schemas\TallaInfolist;
use App\Filament\Resources\Tallas\Tables\TallasTable;
use App\Models\Talla;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TallaResource extends Resource
{
  
    protected static ?string $navigationLabel = 'Tallas';
    protected static ?string $modelLabel = 'Talla';
    protected static ?string $pluralModelLabel = 'Tallas';
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-rectangle-group';
    protected static string | UnitEnum | null $navigationGroup = 'Catalogos';

    protected static ?string $recordTitleAttribute = 'Talla';

    public static function form(Schema $schema): Schema
    {
        return TallaForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TallaInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TallasTable::configure($table);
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
            'index' => ListTallas::route('/'),
            'create' => CreateTalla::route('/create'),
            'view' => ViewTalla::route('/{record}'),
            //'edit' => EditTalla::route('/{record}/edit'),
        ];
    }
}
