<?php

namespace App\Filament\VenderBoletos\Resources\Boletos\Pages;

use App\Filament\VenderBoletos\Resources\Boletos\BoletoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBoleto extends EditRecord
{
    protected static string $resource = BoletoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
