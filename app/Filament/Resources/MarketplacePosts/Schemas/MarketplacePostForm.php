<?php

namespace App\Filament\Resources\MarketplacePosts\Schemas;

use App\Models\Division;
use App\Models\District;
use App\Models\Upazila;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MarketplacePostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->required()
                    ->preload(),
                Select::make('division_id')
                    ->relationship('division', 'name')
                    ->reactive()
                    ->afterStateUpdated(fn (callable $set) => $set('district_id', null)),
                Select::make('district_id')
                    ->relationship('district', 'name', fn ($get) => District::where('division_id', $get('division_id')))
                    ->reactive()
                    ->afterStateUpdated(fn (callable $set) => $set('upazila_id', null)),
                Select::make('upazila_id')
                    ->relationship('upazila', 'name', fn ($get) => Upazila::where('district_id', $get('district_id')))
                    ->required()
                    ->searchable()
                    ->preload(),
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('৳'),
                Select::make('type')
                    ->options([
                        'buy' => 'Buy',
                        'sell' => 'Sell',
                        'rent' => 'Rent',
                    ])
                    ->required(),
                Toggle::make('is_negotiable')
                    ->required(),
                Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'active' => 'Active',
                        'sold' => 'Sold',
                        'expired' => 'Expired',
                    ])
                    ->required()
                    ->default('pending'),
                TextInput::make('views_count')
                    ->numeric()
                    ->disabled()
                    ->default(0),
            ]);
    }
}
