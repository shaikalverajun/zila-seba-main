<?php

namespace App\Filament\Resources\Donors\Schemas;

use App\Models\Division;
use App\Models\District;
use App\Models\Upazila;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class DonorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                Select::make('blood_group')
                    ->options([
                        'A+' => 'A+', 'A-' => 'A-', 'B+' => 'B+', 'B-' => 'B-',
                        'O+' => 'O+', 'O-' => 'O-', 'AB+' => 'AB+', 'AB-' => 'AB-',
                    ])
                    ->required(),
                Select::make('gender')
                    ->options(['male' => 'Male', 'female' => 'Female', 'other' => 'Other']),
                TextInput::make('age')
                    ->numeric(),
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
                    ->required(),
                DatePicker::make('last_donation_date'),
                Toggle::make('is_phone_hidden')
                    ->required(),
                TextInput::make('secondary_phone')
                    ->tel(),
                Select::make('status')
                    ->options(['available' => 'Available', 'unavailable' => 'Unavailable'])
                    ->required()
                    ->default('available'),
            ]);
    }
}
