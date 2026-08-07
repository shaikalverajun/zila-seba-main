<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HelicopterServices\Pages\CreateHelicopterServiceItem;
use App\Filament\Resources\HelicopterServices\Pages\EditHelicopterServiceItem;
use App\Filament\Resources\HelicopterServices\Pages\ListHelicopterServiceItems;
use App\Filament\Resources\HelicopterServices\Schemas\HelicopterServiceItemForm;
use App\Filament\Resources\HelicopterServices\Tables\HelicopterServiceItemsTable;
use App\Models\HelicopterService;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class HelicopterServiceResource extends Resource
{
    protected static ?string $model = HelicopterService::class;
    protected static string|\UnitEnum|null $navigationGroup = 'HELICOPTER SEBA';
    protected static ?string $navigationLabel = 'সেবাসমূহ';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-star';
    protected static ?int $navigationSort = 2;
    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return HelicopterServiceItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HelicopterServiceItemsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListHelicopterServiceItems::route('/'),
            'create' => CreateHelicopterServiceItem::route('/create'),
            'edit'   => EditHelicopterServiceItem::route('/{record}/edit'),
        ];
    }
}
