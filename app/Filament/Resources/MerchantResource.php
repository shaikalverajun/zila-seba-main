<?php

namespace App\Filament\Resources;

use App\Traits\ModeratesDistrict;

use App\Filament\Resources\Merchants\Pages\CreateMerchant;
use App\Filament\Resources\Merchants\Pages\EditMerchant;
use App\Filament\Resources\Merchants\Pages\ListMerchants;
use App\Filament\Resources\Merchants\Schemas\MerchantForm;
use App\Filament\Resources\Merchants\Tables\MerchantsTable;
use App\Models\Merchant;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MerchantResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'SECURITY & ACCESS';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-building-storefront';
    protected static ?int $navigationSort = 2;

    public static function getNavigationBadge(): ?string
    {
        $query = Merchant::where('verification_status', 'pending');
        $user = auth()->user();
        if ($user && $user->user_type === 'moderator' && $user->district_id) {
            $query->where('district_id', $user->district_id);
        }
        $count = $query->count();
        return $count > 0 ? 'NEW ' . $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        $query = Merchant::where('verification_status', 'pending');
        $user = auth()->user();
        if ($user && $user->user_type === 'moderator' && $user->district_id) {
            $query->where('district_id', $user->district_id);
        }
        $count = $query->count();
        return $count > 0 ? $count . ' Merchant Verification(s) pending' : null;
    }


                    use ModeratesDistrict;
    
    

    

    protected static ?string $recordTitleAttribute = 'shop_name';

    public static function form(Schema $schema): Schema
    {
        return MerchantForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MerchantsTable::configure($table);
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
            'index' => ListMerchants::route('/'),
            'create' => CreateMerchant::route('/create'),
            'edit' => EditMerchant::route('/{record}/edit'),
        ];
    }
}
