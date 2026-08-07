<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HelicopterFleets\Pages\CreateHelicopterFleet;
use App\Filament\Resources\HelicopterFleets\Pages\EditHelicopterFleet;
use App\Filament\Resources\HelicopterFleets\Pages\ListHelicopterFleets;
use App\Filament\Resources\HelicopterFleets\Schemas\HelicopterFleetForm;
use App\Filament\Resources\HelicopterFleets\Tables\HelicopterFleetsTable;
use App\Models\Helicopter;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class HelicopterFleetResource extends Resource
{
    protected static ?string $model = Helicopter::class;
    protected static string|\UnitEnum|null $navigationGroup = 'HELICOPTER SEBA';
    protected static ?string $navigationLabel = 'হেলিকপ্টার ফ্লিট';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-paper-airplane';
    protected static ?int $navigationSort = 1;
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return HelicopterFleetForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HelicopterFleetsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListHelicopterFleets::route('/'),
            'create' => CreateHelicopterFleet::route('/create'),
            'edit'   => EditHelicopterFleet::route('/{record}/edit'),
        ];
    }
}
