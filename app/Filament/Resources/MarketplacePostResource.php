<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MarketplacePosts\Pages\CreateMarketplacePost;
use App\Filament\Resources\MarketplacePosts\Pages\EditMarketplacePost;
use App\Filament\Resources\MarketplacePosts\Pages\ListMarketplacePosts;
use App\Filament\Resources\MarketplacePosts\Schemas\MarketplacePostForm;
use App\Filament\Resources\MarketplacePosts\Tables\MarketplacePostsTable;
use App\Models\MarketplacePost;
use App\Traits\ModeratesDistrict;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MarketplacePostResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'COMMUNITY CORNER';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-megaphone';
    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        $count = MarketplacePost::where('status', 'pending')->count();
        return $count > 0 ? 'NEW ' . $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        $count = MarketplacePost::where('status', 'pending')->count();
        return $count > 0 ? $count . ' Marketplace Post(s) awaiting review' : null;
    }

                    use ModeratesDistrict;
    
    

    

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return MarketplacePostForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MarketplacePostsTable::configure($table);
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
            'index' => ListMarketplacePosts::route('/'),
            'create' => CreateMarketplacePost::route('/create'),
            'edit' => EditMarketplacePost::route('/{record}/edit'),
        ];
    }
}
