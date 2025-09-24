<?php

namespace App\Filament\Resources\Maquileros;

use App\Filament\Resources\Maquileros\Pages\CreateMaquilero;
use App\Filament\Resources\Maquileros\Pages\EditMaquilero;
use App\Filament\Resources\Maquileros\Pages\ListMaquileros;
use App\Filament\Resources\Maquileros\Pages\ViewMaquilero;
use App\Filament\Resources\Maquileros\Schemas\MaquileroForm;
use App\Filament\Resources\Maquileros\Schemas\MaquileroInfolist;
use App\Filament\Resources\Maquileros\Tables\MaquilerosTable;
use App\Models\Maquilero;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class MaquileroResource extends Resource
{
    protected static ?string $model = Maquilero::class;

    protected static ?string $navigationLabel = 'Maquileros';
    protected static ?string $modelLabel = 'Maquilero';
    protected static ?string $pluralModelLabel = 'Maquileros';
    //protected static string | BackedEnum | null $navigationIcon = 'cog';
    //protected static string | BackedEnum | null $navigationIcon = 'home-modern';
       protected static string|BackedEnum|null $navigationIcon = Heroicon::HomeModern;
    protected static string | UnitEnum | null $navigationGroup = 'Catalogos';

    protected static ?string $recordTitleAttribute = 'Maquilero';

    public static function form(Schema $schema): Schema
    {
        return MaquileroForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MaquileroInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MaquilerosTable::configure($table);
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
            'index' => ListMaquileros::route('/'),
            'create' => CreateMaquilero::route('/create'),
            'view' => ViewMaquilero::route('/{record}'),
            //'edit' => EditMaquilero::route('/{record}/edit'),
        ];
    }
}
