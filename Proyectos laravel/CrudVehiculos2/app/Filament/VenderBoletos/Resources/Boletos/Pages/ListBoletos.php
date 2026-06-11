<?php

namespace App\Filament\VenderBoletos\Resources\Boletos\Pages;

use App\Filament\VenderBoletos\Resources\Boletos\BoletoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBoletos extends ListRecords
{
    protected static string $resource = BoletoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
