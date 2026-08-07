<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MarketplaceCategories\Pages\CreateMarketplaceCategory;
use App\Filament\Resources\MarketplaceCategories\Pages\EditMarketplaceCategory;
use App\Filament\Resources\MarketplaceCategories\Pages\ListMarketplaceCategories;
use App\Filament\Resources\MarketplaceCategories\Schemas\MarketplaceCategoryForm;
use App\Filament\Resources\MarketplaceCategories\Tables\MarketplaceCategoriesTable;
use App\Models\MarketplaceCategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MarketplaceCategoryResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'COMMUNITY CORNER';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-squares-2x2';
    protected static ?int $navigationSort = 2;

                    
    

    

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return MarketplaceCategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MarketplaceCategoriesTable::configure($table);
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
            'index' => ListMarketplaceCategories::route('/'),
            'create' => CreateMarketplaceCategory::route('/create'),
            'edit' => EditMarketplaceCategory::route('/{record}/edit'),
        ];
    }
}
