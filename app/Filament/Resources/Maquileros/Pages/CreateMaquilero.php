<?php

namespace App\Filament\Resources\Maquileros\Pages;

use App\Filament\Resources\Maquileros\MaquileroResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMaquilero extends CreateRecord
{
    protected static string $resource = MaquileroResource::class;
     protected function getRedirectURL(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
