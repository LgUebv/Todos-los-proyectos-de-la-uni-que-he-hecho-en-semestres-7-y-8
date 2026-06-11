<?php

namespace App\Filament\VenderBoletos\Resources\Boletos;

use App\Filament\VenderBoletos\Resources\Boletos\Pages\CreateBoleto;
use App\Filament\VenderBoletos\Resources\Boletos\Pages\EditBoleto;
use App\Filament\VenderBoletos\Resources\Boletos\Pages\ListBoletos;
use App\Filament\VenderBoletos\Resources\Boletos\Schemas\BoletoForm;
use App\Filament\VenderBoletos\Resources\Boletos\Tables\BoletosTable;
use App\Models\Boleto;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BoletoResource extends Resource
{
    protected static ?string $model = Boleto::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'folio';

    public static function form(Schema $schema): Schema
    {
        return BoletoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BoletosTable::configure($table);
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
            'index' => ListBoletos::route('/'),
            'create' => CreateBoleto::route('/create'),
            'edit' => EditBoleto::route('/{record}/edit'),
        ];
    }
}
