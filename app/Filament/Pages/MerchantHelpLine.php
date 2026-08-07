<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;

class MerchantHelpLine extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-phone';
    protected static ?string $title = 'Help Line';
    protected static ?string $navigationLabel = 'Help Line';
    protected static string|\UnitEnum|null $navigationGroup = 'Support';
    protected static ?int $navigationSort = 10;
    protected string $view = 'filament.pages.merchant-help-line';

    public static function canAccess(): bool
    {
        $user = Auth::user();
        return $user && ($user->user_type === 'merchant' || $user->hasAnyRole(['merchant', 'martchen']));
    }
}
