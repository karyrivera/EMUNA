<?php

namespace App\Filament\Resources\Modelos\Pages;

use App\Filament\Resources\Modelos\ModelosResource;
use Filament\Resources\Pages\CreateRecord;

class CreateModelos extends CreateRecord
{
    protected static string $resource = ModelosResource::class;
     protected function getRedirectURL(): string
    {
        return $this->getResource()::getUrl('index');
    }
protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Aquí puedes modificar los datos del formulario antes de crear el registro
        // Por ejemplo, puedes agregar datos adicionales o transformar los datos existentes
        dd($data);
        return $data;
    }
    protected function afterCreate(): void
    {
       DB::transaction(function () {
           $this->record->load('telasModelo');
           foreach ($this->record->telasModelo as $pivot) {
               TelaModelo::query()
                   ->where('modelo_id', $pivot->modelo_id)
                   ->where('tela_id', $pivot->tela_id);
           }
       });
    }
}
