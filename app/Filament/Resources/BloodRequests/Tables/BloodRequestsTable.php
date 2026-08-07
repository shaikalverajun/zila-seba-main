<?php

namespace App\Filament\Resources\BloodRequests\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BloodRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')->label('Requester'),
                TextColumn::make('blood_group')
                    ->badge()
                    ->color('danger')
                    ->searchable(),
                TextColumn::make('division.name')->label('Division'),
                TextColumn::make('district.name')->label('District'),
                TextColumn::make('upazila.name')->label('Upazila'),
                TextColumn::make('hospital_name')
                    ->searchable(),
                TextColumn::make('required_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('urgency')
                    ->badge()
                    ->color(fn ($state) => $state === 'critical' ? 'danger' : 'warning')
                    ->searchable(),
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
