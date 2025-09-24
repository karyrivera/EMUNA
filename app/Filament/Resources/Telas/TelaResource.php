<?php

namespace App\Filament\Resources\Telas;

use App\Filament\Resources\Telas\Pages\CreateTela;
use App\Filament\Resources\Telas\Pages\EditTela;
use App\Filament\Resources\Telas\Pages\ListTelas;
use App\Filament\Resources\Telas\Pages\ViewTela;
use App\Filament\Resources\Telas\Schemas\TelaForm;
use App\Filament\Resources\Telas\Schemas\TelaInfolist;
use App\Filament\Resources\Telas\Tables\TelasTable;
use App\Models\Tela;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TelaResource extends Resource
{
    
    
    protected static ?string $navigationLabel = 'Telas';
    protected static ?string $modelLabel = 'Tela';
    protected static ?string $pluralModelLabel = 'Telas';
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-scissors';
    protected static string | UnitEnum | null $navigationGroup = 'Catalogos';

    protected static ?string $recordTitleAttribute = 'Tela';

    public static function form(Schema $schema): Schema
    {
        return TelaForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TelaInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TelasTable::configure($table);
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
            'index' => ListTelas::route('/'),
            'create' => CreateTela::route('/create'),
            'view' => ViewTela::route('/{record}'),
            //'edit' => EditTela::route('/{record}/edit'),
        ];
    }
}
