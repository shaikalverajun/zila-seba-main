<?php

namespace App\Filament\Resources\MerchantGuidelineAcceptances;

use App\Filament\Resources\MerchantGuidelineAcceptances\Pages\ManageMerchantGuidelineAcceptances;
use App\Models\MerchantGuidelineAcceptance;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class MerchantGuidelineAcceptanceResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'SECURITY & ACCESS';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?int $navigationSort = 5;

    
    

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Merchant / User')
                    ->searchable()
                    ->sortable()
                    ->description(fn ($record) => $record->user?->email),
                
                Tables\Columns\TextColumn::make('version')
                    ->label('Accepted Version')
                    ->sortable()
                    ->alignCenter()
                    ->badge()
                    ->color('indigo')
                    ->formatStateUsing(fn ($state) => "v{$state}"),

                Tables\Columns\TextColumn::make('status')
                    ->label('Acceptance Status')
                    ->badge()
                    ->color('emerald')
                    ->formatStateUsing(fn ($state) => strtoupper($state)),

                Tables\Columns\TextColumn::make('accepted_date')
                    ->label('Acceptance Date')
                    ->date('M d, Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('accepted_time')
                    ->label('Acceptance Time')
                    ->time('h:i A')
                    ->sortable(),

                Tables\Columns\TextColumn::make('ip_address')
                    ->label('IP Address')
                    ->searchable()
                    ->placeholder('N/A'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('version')
                    ->options(fn () => MerchantGuidelineAcceptance::distinct()->pluck('version', 'version')->mapWithKeys(fn ($v) => [$v => "v{$v}"])->toArray()),
            ])
            ->actions([
                \Filament\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageMerchantGuidelineAcceptances::route('/'),
        ];
    }
}
