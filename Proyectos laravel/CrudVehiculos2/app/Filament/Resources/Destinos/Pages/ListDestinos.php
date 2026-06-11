<?php

namespace App\Filament\Resources\Destinos\Pages;

use App\Filament\Resources\Destinos\DestinoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDestinos extends ListRecords
{
    protected static string $resource = DestinoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
