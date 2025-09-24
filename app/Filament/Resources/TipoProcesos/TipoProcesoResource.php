<?php

namespace App\Filament\Resources\TipoProcesos;

use App\Filament\Resources\TipoProcesos\Pages\CreateTipoProceso;
use App\Filament\Resources\TipoProcesos\Pages\EditTipoProceso;
use App\Filament\Resources\TipoProcesos\Pages\ListTipoProcesos;
use App\Filament\Resources\TipoProcesos\Pages\ViewTipoProceso;
use App\Filament\Resources\TipoProcesos\Schemas\TipoProcesoForm;
use App\Filament\Resources\TipoProcesos\Schemas\TipoProcesoInfolist;
use App\Filament\Resources\TipoProcesos\Tables\TipoProcesosTable;
use App\Models\TipoProceso;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class TipoProcesoResource extends Resource
{
    protected static ?string $model = TipoProceso::class;

    protected static ?string $navigationLabel = 'Tipos de Procesos';
    protected static ?string $modelLabel = 'Tipo de Proceso';
    protected static ?string $pluralModelLabel = 'Tipos de Procesos';
    protected static string | BackedEnum | null $navigationIcon = Heroicon::Beaker;
    protected static string | UnitEnum | null $navigationGroup = 'Catalogos';

    protected static ?string $recordTitleAttribute = 'Tipos de Procesos';

    public static function form(Schema $schema): Schema
    {
        return TipoProcesoForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TipoProcesoInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TipoProcesosTable::configure($table);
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
            'index' => ListTipoProcesos::route('/'),
            'create' => CreateTipoProceso::route('/create'),
            'view' => ViewTipoProceso::route('/{record}'),
            //'edit' => EditTipoProceso::route('/{record}/edit'),
        ];
    }
}
