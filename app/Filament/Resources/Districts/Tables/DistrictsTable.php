<?php

namespace App\Filament\Resources\Districts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class DistrictsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('division.bn_name')
                    ->label('বিভাগ')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('name')
                    ->label('English Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('bn_name')
                    ->label('বাংলা নাম')
                    ->searchable(),
                TextColumn::make('upazilas_count')
                    ->counts('upazilas')
                    ->label('উপজেলা')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('division')
                    ->relationship('division', 'bn_name')
                    ->label('বিভাগ অনুযায়ী ফিল্টার করুন')
                    ->searchable(),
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
