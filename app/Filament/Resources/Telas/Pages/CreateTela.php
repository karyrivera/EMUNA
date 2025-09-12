<?php

namespace App\Filament\Resources\Telas\Pages;

use App\Filament\Resources\Telas\TelaResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTela extends CreateRecord
{
    protected static string $resource = TelaResource::class;
    protected function getRedirectURL(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
