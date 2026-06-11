<?php

namespace App\Filament\Resources\Destinos\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DestinoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->required(),
                TextInput::make('estado')
                    ->required(),
                TextInput::make('terminal')
                    ->required(),
                TextInput::make('tiempo_estimado')
                    ->required()
                    ->numeric(),
            ]);
    }
}
