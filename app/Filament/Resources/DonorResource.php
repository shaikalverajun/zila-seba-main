<?php

namespace App\Filament\Resources;

use App\Traits\ModeratesDistrict;

use App\Filament\Resources\Donors\Pages\CreateDonor;
use App\Filament\Resources\Donors\Pages\EditDonor;
use App\Filament\Resources\Donors\Pages\ListDonors;
use App\Filament\Resources\Donors\Schemas\DonorForm;
use App\Filament\Resources\Donors\Tables\DonorsTable;
use App\Models\Donor;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DonorResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'COMMUNITY CORNER';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user-plus';
    protected static ?int $navigationSort = 3;

                    use ModeratesDistrict;
    
    

    

    protected static ?string $recordTitleAttribute = 'blood_group';

    public static function getNavigationBadge(): ?string
    {
        $count = Donor::whereDate('created_at', today())->count();
        return $count > 0 ? 'NEW ' . $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        $count = Donor::whereDate('created_at', today())->count();
        return $count > 0 ? 'Today: ' . $count . ' new Donor registration(s)' : null;
    }

    public static function form(Schema $schema): Schema
    {
        return DonorForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DonorsTable::configure($table);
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
            'index' => ListDonors::route('/'),
            'create' => CreateDonor::route('/create'),
            'edit' => EditDonor::route('/{record}/edit'),
        ];
    }
}
