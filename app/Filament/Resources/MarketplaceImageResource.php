<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MarketplaceImages\Pages\CreateMarketplaceImage;
use App\Filament\Resources\MarketplaceImages\Pages\EditMarketplaceImage;
use App\Filament\Resources\MarketplaceImages\Pages\ListMarketplaceImages;
use App\Filament\Resources\MarketplaceImages\Schemas\MarketplaceImageForm;
use App\Filament\Resources\MarketplaceImages\Tables\MarketplaceImagesTable;
use App\Models\MarketplaceImage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MarketplaceImageResource extends Resource
{
    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    

    public static function form(Schema $schema): Schema
    {
        return MarketplaceImageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MarketplaceImagesTable::configure($table);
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
            'index' => ListMarketplaceImages::route('/'),
            'create' => CreateMarketplaceImage::route('/create'),
            'edit' => EditMarketplaceImage::route('/{record}/edit'),
        ];
    }
}
