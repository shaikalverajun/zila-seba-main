<?php

namespace App\Filament\Resources\BloodRequests\Schemas;

use App\Models\Division;
use App\Models\District;
use App\Models\Upazila;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class BloodRequestForm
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
                TextInput::make('hospital_name')
                    ->required(),
                TextInput::make('contact_phone')
                    ->tel()
                    ->required(),
                DatePicker::make('required_date')
                    ->required(),
                TimePicker::make('required_time'),
                Select::make('urgency')
                    ->options(['normal' => 'Normal', 'critical' => 'Critical'])
                    ->required()
                    ->default('normal'),
                Select::make('status')
                    ->options(['open' => 'Open', 'fulfilled' => 'Fulfilled', 'cancelled' => 'Cancelled'])
                    ->required()
                    ->default('open'),
                FileUpload::make('blood_image')
                    ->image(),
            ]);
    }
}
