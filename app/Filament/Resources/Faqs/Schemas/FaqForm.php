<?php

namespace App\Filament\Resources\Faqs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class FaqForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('question')
                    ->label('Question')
                    ->placeholder('Enter the FAQ question...')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('answer')
                    ->label('Answer')
                    ->placeholder('Enter the detailed answer...')
                    ->required()
                    ->rows(5)
                    ->columnSpanFull(),
                Select::make('category')
                    ->label('Category')
                    ->options([
                        'general'     => 'Getting Started',
                        'marketplace' => 'Orders & Delivery',
                        'payments'    => 'Payments & Payouts',
                        'merchant'    => 'Merchant Account',
                        'blood'       => 'Safety & Trust',
                        'account'     => 'Account Settings',
                    ])
                    ->required()
                    ->default('general')
                    ->native(false),
            ]);
    }
}
