<?php

namespace App\Filament\VenderBoletos\Resources\Boletos\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BoletoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('folio')
                    ->required(),
                TextInput::make('nombre_pasajero')
                    ->required(),
                TextInput::make('asiento')
                    ->required(),
                TextInput::make('precio')
                    ->required()
                    ->numeric(),
                DatePicker::make('fecha_viaje')
                    ->required(),
            ]);
    }
}
