<?php

namespace App\Filament\Resources\Centrals\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CentralForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->required(),
                TextInput::make('direccion')
                    ->required(),
                TextInput::make('telefono')
                    ->tel()
                    ->required(),
            ]);
    }
}
