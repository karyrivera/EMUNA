<?php

namespace App\Filament\Resources\Avios\Pages;

use App\Filament\Resources\Avios\AvioResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAvios extends ListRecords
{
    protected static string $resource = AvioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
