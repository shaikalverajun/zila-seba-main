<?php

namespace App\Filament\Resources\Banners\Schemas;

use App\Models\Division;
use App\Models\District;
use App\Models\Upazila;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BannerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->maxLength(255),
                TextInput::make('subtitle')
                    ->maxLength(255),
                Select::make('page')
                    ->options([
                        'home' => 'Home Page',
                        'zila-hat' => 'Zila Hat',
                        'marketplace' => 'Marketplace',
                        'jobs' => 'Job Portal',
                        'blood' => 'Blood Bank',
                        'services' => 'Service Directory',
                        'events' => 'Event Portal',
                    ])
                    ->default('home')
                    ->required(),
                Select::make('placement')
                    ->options([
                        'hero' => 'Hero Banner (Top)',
                        'middle' => 'Middle Content',
                        'bottom' => 'Bottom Content',
                        'sidebar' => 'Sidebar',
                    ])
                    ->default('hero')
                    ->required(),
                Select::make('division_id')
                    ->relationship('division', 'name')
                    ->reactive()
                    ->afterStateUpdated(fn (callable $set) => $set('district_id', null)),
                Select::make('district_id')
                    ->relationship('district', 'name', fn ($get) => District::where('division_id', $get('division_id')))
                    ->reactive()
                    ->afterStateUpdated(fn (callable $set) => $set('upazila_id', null)),
                Select::make('upazila_id')
                    ->relationship('upazila', 'name', fn ($get) => Upazila::where('district_id', $get('district_id'))),
                FileUpload::make('image_path')
                    ->image()
                    ->disk('public')
                    ->directory('banners')
                    ->imageEditor()
                    ->columnSpanFull()
                    ->required()
                    ->helperText('Drag and drop your banner image here.'),
                TextInput::make('link_url')
                    ->url(),
                TextInput::make('button_text')
                    ->maxLength(100),
                DateTimePicker::make('starts_at'),
                DateTimePicker::make('expires_at'),
                Toggle::make('is_active')
                    ->default(true),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0),
            ]);
    }
}
