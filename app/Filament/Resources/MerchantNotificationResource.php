<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MerchantNotifications\Pages\CreateMerchantNotification;
use App\Filament\Resources\MerchantNotifications\Pages\EditMerchantNotification;
use App\Filament\Resources\MerchantNotifications\Pages\ListMerchantNotifications;
use App\Filament\Resources\MerchantNotifications\Schemas\MerchantNotificationForm;
use App\Filament\Resources\MerchantNotifications\Tables\MerchantNotificationsTable;
use App\Models\MerchantNotification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class MerchantNotificationResource extends Resource
{
    protected static ?string $model = MerchantNotification::class;
    protected static string|\UnitEnum|null $navigationGroup = 'SYSTEM CONFIG';
    protected static ?string $navigationLabel = 'মার্চেন্ট নোটিশ (Merchant Notice)';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-bell';
    protected static ?int $navigationSort = 15;
    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return MerchantNotificationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MerchantNotificationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListMerchantNotifications::route('/'),
            'create' => CreateMerchantNotification::route('/create'),
            'edit'   => EditMerchantNotification::route('/{record}/edit'),
        ];
    }
}
