<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HelicopterBookings\Pages\EditHelicopterBooking;
use App\Filament\Resources\HelicopterBookings\Pages\ListHelicopterBookings;
use App\Filament\Resources\HelicopterBookings\Schemas\HelicopterBookingForm;
use App\Filament\Resources\HelicopterBookings\Tables\HelicopterBookingsTable;
use App\Models\HelicopterBooking;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class HelicopterBookingResource extends Resource
{
    protected static ?string $model = HelicopterBooking::class;
    protected static string|\UnitEnum|null $navigationGroup = 'HELICOPTER SEBA';
    protected static ?string $navigationLabel = 'বুকিং তালিকা';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?int $navigationSort = 3;
    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationBadge(): ?string
    {
        $count = HelicopterBooking::where('status', 'pending')->count();
        return $count > 0 ? 'NEW ' . $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        $count = HelicopterBooking::where('status', 'pending')->count();
        return $count > 0 ? $count . ' Helicopter Booking(s) pending review' : null;
    }

    public static function form(Schema $schema): Schema
    {
        return HelicopterBookingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HelicopterBookingsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function canCreate(): bool
    {
        return false; // Bookings are created via frontend only
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHelicopterBookings::route('/'),
            'edit'  => EditHelicopterBooking::route('/{record}/edit'),
        ];
    }
}
