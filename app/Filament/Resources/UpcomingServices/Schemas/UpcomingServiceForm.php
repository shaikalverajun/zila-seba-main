<?php

namespace App\Filament\Resources\UpcomingServices\Schemas;

use Filament\Schemas\Schema;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;

class UpcomingServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->required()->maxLength(255)->label('Title'),
                TextInput::make('description')->required()->maxLength(255)->label('Description'),
                TextInput::make('icon')->maxLength(255)->label('Icon (Emoji or text)')->default('📦'),
                TextInput::make('color_class')->maxLength(255)->label('Color Class')->default('from-amber-500/10 to-amber-600/5')->hint('Tailwind gradient classes'),
                TextInput::make('text_class')->maxLength(255)->label('Text Class')->default('text-amber-600')->hint('Tailwind text color class'),
                TextInput::make('sort_order')->numeric()->default(0)->label('Sort Order'),
                Toggle::make('is_active')->default(true)->label('Active'),
            ]);
    }
}
