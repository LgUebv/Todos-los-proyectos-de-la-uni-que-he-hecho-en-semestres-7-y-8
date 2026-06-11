<?php

namespace App\Filament\Resources\Destinos;

use App\Filament\Resources\Destinos\Pages\CreateDestino;
use App\Filament\Resources\Destinos\Pages\EditDestino;
use App\Filament\Resources\Destinos\Pages\ListDestinos;
use App\Filament\Resources\Destinos\Schemas\DestinoForm;
use App\Filament\Resources\Destinos\Tables\DestinosTable;
use App\Models\Destino;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DestinoResource extends Resource
{
    protected static ?string $model = Destino::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nombre';

    public static function form(Schema $schema): Schema
    {
        return DestinoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DestinosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDestinos::route('/'),
            'create' => CreateDestino::route('/create'),
            'edit' => EditDestino::route('/{record}/edit'),
        ];
    }
}
