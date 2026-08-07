<?php

namespace App\Filament\Resources\HelicopterFleets\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class HelicopterFleetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('ছবি')
                    ->circular()
                    ->size(50),

                TextColumn::make('name')
                    ->label('নাম')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('capacity')
                    ->label('ধারণক্ষমতা')
                    ->badge()
                    ->color('info'),

                TextColumn::make('speed')
                    ->label('গতি'),

                TextColumn::make('range')
                    ->label('পরিসীমা'),

                TextColumn::make('price')
                    ->label('ভাড়া')
                    ->badge()
                    ->color('success'),

                IconColumn::make('is_active')
                    ->label('সক্রিয়')
                    ->boolean(),

                TextColumn::make('created_at')
                    ->label('যোগের তারিখ')
                    ->date('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_active')->label('সক্রিয় অবস্থা'),
            ])
            ->recordActions([
                EditAction::make(),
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
