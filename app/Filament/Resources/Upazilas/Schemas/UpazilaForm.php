<?php

namespace App\Filament\Resources\Upazilas\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UpazilaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('district_id')
                    ->relationship('district', 'name')
                    ->required()
                    ->preload()
                    ->searchable(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('bn_name')
                    ->label('Bangla Name'),
                TextInput::make('url')
                    ->url()
                    ->label('Official URL'),
            ]);
    }
}
