<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;

class MerchantGuidelines extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-book-open';
    protected static ?string $title = 'Merchant Guidelines';
    protected static ?string $navigationLabel = 'Guidelines';
    protected static string|\UnitEnum|null $navigationGroup = 'Support';
    protected static ?int $navigationSort = 11;
    protected string $view = 'filament.pages.merchant-guidelines';

    public static function canAccess(): bool
    {
        $user = Auth::user();
        return $user && ($user->user_type === 'merchant' || $user->hasAnyRole(['merchant', 'martchen']));
    }
}
