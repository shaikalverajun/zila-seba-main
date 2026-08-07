<?php
 
namespace App\Filament\Resources\HelicopterBookings\Schemas;
 
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Placeholder;
use Illuminate\Support\HtmlString;

class HelicopterBookingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(2)->components([

            // ===== LEFT COLUMN: All booking info =====
            Grid::make(1)->columnSpan(1)->schema([

                // --- Passenger Info ---
                Section::make('যাত্রীর ব্যক্তিগত তথ্য')
                    ->description('Passenger Personal Information')
                    ->icon('heroicon-o-user-circle')
                    ->schema([
                        Grid::make(2)->schema([
                            Placeholder::make('name')
                                ->label('যাত্রীর নাম (Full Name)')
                                ->content(fn ($record) => $record?->name ?? '—'),

                            Placeholder::make('mobile')
                                ->label('মোবাইল নম্বর (Mobile)')
                                ->content(fn ($record) => $record?->mobile ?? '—'),

                            Placeholder::make('email')
                                ->label('ইমেইল ঠিকানা (Email)')
                                ->content(fn ($record) => $record?->email ?? '—')
                                ->columnSpan(1),

                            Placeholder::make('passengers')
                                ->label('মোট যাত্রী (Passengers)')
                                ->content(fn ($record) => $record?->passengers ?? '—')
                                ->columnSpan(1),
                        ]),
                    ]),

                // --- Trip & Flight Details ---
                Section::make('যাত্রার বিবরণ ও ফ্লাইট তথ্য')
                    ->description('Trip & Flight Schedule Details')
                    ->icon('heroicon-o-paper-airplane')
                    ->schema([
                        Grid::make(2)->schema([
                            Placeholder::make('trip_type')
                                ->label('ট্রিপের ধরন (Trip Type)')
                                ->content(fn ($record) => match($record?->trip_type) {
                                    'one_way'     => '➡ One Way (একমুখী)',
                                    'round_trip'  => '🔄 Round Trip (রাউন্ড ট্রিপ)',
                                    'charter'     => '✈ Charter (চার্টার)',
                                    default       => $record?->trip_type ?? '—',
                                }),

                            Placeholder::make('helicopter_type')
                                ->label('হেলিকপ্টার মডেল (Helicopter Type)')
                                ->content(fn ($record) => $record?->helicopter_type ?? '—'),

                            Placeholder::make('travel_date')
                                ->label('যাত্রার তারিখ (Travel Date)')
                                ->content(fn ($record) => $record?->travel_date ?? '—'),

                            Placeholder::make('travel_time')
                                ->label('যাত্রার সময় (Travel Time)')
                                ->content(fn ($record) => $record?->travel_time ?? '—'),
                        ]),

                        Grid::make(2)->schema([
                            Placeholder::make('pickup_location')
                                ->label('পিকআপ লোকেশন (Pickup Location)')
                                ->content(fn ($record) => $record?->pickup_location ?? '—'),

                            Placeholder::make('destination')
                                ->label('গন্তব্য স্থান (Destination)')
                                ->content(fn ($record) => $record?->destination ?? '—'),

                            Placeholder::make('current_location')
                                ->label('বর্তমান অবস্থান (Current Location)')
                                ->content(fn ($record) => $record?->current_location ?? '—')
                                ->columnSpan(2),
                        ]),

                        Grid::make(1)->schema([
                            Placeholder::make('purpose')
                                ->label('ভ্রমণের উদ্দেশ্য (Purpose of Trip)')
                                ->content(fn ($record) => $record?->purpose ?? '—'),

                            Placeholder::make('special_request')
                                ->label('বিশেষ অনুরোধ (Special Requests & Notes)')
                                ->content(fn ($record) => $record?->special_request
                                    ? new HtmlString('<span style="white-space:pre-line">' . e($record->special_request) . '</span>')
                                    : new HtmlString('<em style="color:#9ca3af">কোনো বিশেষ অনুরোধ নেই</em>')),
                        ]),
                    ]),

            ]),

            // ===== RIGHT COLUMN: Status control + booking meta =====
            Grid::make(1)->columnSpan(1)->schema([

                // --- Status Update ---
                Section::make('বুকিং স্ট্যাটাস নিয়ন্ত্রণ')
                    ->description('Booking Status & Control')
                    ->icon('heroicon-o-check-badge')
                    ->schema([
                        Select::make('status')
                            ->label('স্ট্যাটাস পরিবর্তন করুন')
                            ->options([
                                'pending'   => '🕐 মুলতবি (Pending)',
                                'confirmed' => '✅ নিশ্চিত (Confirmed)',
                                'completed' => '🏁 সম্পন্ন (Completed)',
                                'cancelled' => '❌ বাতিল (Cancelled)',
                            ])
                            ->native(false)
                            ->required(),
                    ]),

                // --- Booking Meta Info ---
                Section::make('বুকিং তথ্য')
                    ->description('Booking Record Details')
                    ->icon('heroicon-o-information-circle')
                    ->schema([
                        Placeholder::make('id')
                            ->label('বুকিং আইডি (Booking ID)')
                            ->content(fn ($record) => '#' . ($record?->id ?? '—')),

                        Placeholder::make('created_at')
                            ->label('বুকিং তারিখ (Booked At)')
                            ->content(fn ($record) => $record?->created_at
                                ? $record->created_at->format('d M Y, h:i A')
                                : '—'),

                        Placeholder::make('updated_at')
                            ->label('সর্বশেষ আপডেট (Last Updated)')
                            ->content(fn ($record) => $record?->updated_at
                                ? $record->updated_at->format('d M Y, h:i A')
                                : '—'),
                    ]),

            ]),

        ]);
    }
}
