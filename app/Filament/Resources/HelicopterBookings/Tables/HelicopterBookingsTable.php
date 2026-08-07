<?php

namespace App\Filament\Resources\HelicopterBookings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class HelicopterBookingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('নাম')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('mobile')
                    ->label('মোবাইল')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('trip_type')
                    ->label('ট্রিপ')
                    ->badge()
                    ->formatStateUsing(fn($state) => match($state) {
                        'one-way'   => 'এক পথ',
                        'round'     => 'রাউন্ড ট্রিপ',
                        'charter'   => 'চার্টার',
                        default     => $state,
                    })
                    ->color('info'),

                TextColumn::make('helicopter_type')
                    ->label('হেলিকপ্টার')
                    ->badge()
                    ->color('primary'),

                TextColumn::make('pickup_location')
                    ->label('পিকআপ')
                    ->limit(25),

                TextColumn::make('destination')
                    ->label('গন্তব্য')
                    ->limit(25),

                TextColumn::make('travel_date')
                    ->label('যাত্রার তারিখ')
                    ->sortable(),

                TextColumn::make('passengers')
                    ->label('যাত্রী')
                    ->badge()
                    ->color('gray'),

                TextColumn::make('status')
                    ->label('স্ট্যাটাস')
                    ->badge()
                    ->formatStateUsing(fn($state) => match($state) {
                        'confirmed'  => 'নিশ্চিত',
                        'cancelled'  => 'বাতিল',
                        'completed'  => 'সম্পন্ন',
                        default      => 'মুলতবি',
                    })
                    ->color(fn($state) => match($state) {
                        'confirmed'  => 'success',
                        'cancelled'  => 'danger',
                        'completed'  => 'info',
                        default      => 'warning',
                    }),

                TextColumn::make('created_at')
                    ->label('বুকিং তারিখ')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('স্ট্যাটাস ফিল্টার')
                    ->options([
                        'pending'   => 'মুলতবি',
                        'confirmed' => 'নিশ্চিত',
                        'completed' => 'সম্পন্ন',
                        'cancelled' => 'বাতিল',
                    ]),

                SelectFilter::make('trip_type')
                    ->label('ট্রিপের ধরন')
                    ->options([
                        'one-way' => 'এক পথ',
                        'round'   => 'রাউন্ড ট্রিপ',
                        'charter' => 'চার্টার',
                    ]),
            ])
            ->recordActions([
                EditAction::make()->label('বিস্তারিত / স্ট্যাটাস'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped();
    }
}
