<?php

namespace App\Filament\Resources\Donors\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DonorsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')->label('Donor Name'),
                TextColumn::make('blood_group')
                    ->badge()
                    ->color('danger')
                    ->searchable(),
                TextColumn::make('gender')->label('Gender'),
                TextColumn::make('age')->label('Age'),
                TextColumn::make('division.name')->label('Division'),
                TextColumn::make('district.name')->label('District'),
                TextColumn::make('upazila.name')->label('Upazila'),
                TextColumn::make('last_donation_date')
                    ->date()
                    ->sortable(),
                IconColumn::make('is_phone_hidden')
                    ->boolean(),
                TextColumn::make('status')
                    ->badge()
                    ->searchable(),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('blood_group')
                    ->options(['A+' => 'A+', 'A-' => 'A-', 'B+' => 'B+', 'B-' => 'B-', 'O+' => 'O+', 'O-' => 'O-', 'AB+' => 'AB+', 'AB-' => 'AB-']),
                \Filament\Tables\Filters\SelectFilter::make('division_id')
                    ->relationship('division', 'name'),
                \Filament\Tables\Filters\SelectFilter::make('district_id')
                    ->relationship('district', 'name'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
