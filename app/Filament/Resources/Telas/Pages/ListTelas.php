<?php

namespace App\Filament\Resources\Telas\Pages;

use App\Filament\Resources\Telas\TelaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTelas extends ListRecords
{
    protected static string $resource = TelaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
