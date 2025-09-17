<?php

namespace App\Filament\Resources\Maquileros\Pages;

use App\Filament\Resources\Maquileros\MaquileroResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMaquileros extends ListRecords
{
    protected static string $resource = MaquileroResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
