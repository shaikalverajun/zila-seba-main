<?php

namespace App\Filament\Resources\MarketplaceCategories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MarketplaceCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('name_bn'),
                TextInput::make('icon'),
                \Filament\Forms\Components\FileUpload::make('icon_image')
                    ->image()
                    ->disk('public')
                    ->directory('marketplace-categories'),
            ]);
    }
}
