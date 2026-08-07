<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class ModeratorPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('moderator')
            ->path('moderator')
            ->login(\App\Filament\Pages\Auth\ModeratorLogin::class)
            ->favicon(\App\Models\Setting::get('site_favicon') ? \Storage::url(\App\Models\Setting::get('site_favicon')) : asset('favicon.ico'))
            ->brandName('Zila Seba BD')
            ->brandLogo(fn () => view('filament.logo'))
            ->brandLogoHeight('3rem')
            ->userMenuItems([
                \Filament\Navigation\MenuItem::make()
                    ->label('Homepage')
                    ->url('/')
                    ->icon('heroicon-o-home'),
                \Filament\Navigation\MenuItem::make()
                    ->label('User Dashboard')
                    ->url('/dashboard')
                    ->icon('heroicon-o-user'),
            ])
            ->colors([
                'primary' => Color::Teal,
            ])
            ->resources([
                \App\Filament\Resources\MarketplacePostResource::class,
                \App\Filament\Resources\DonorResource::class,
                \App\Filament\Resources\BloodRequestResource::class,
                \App\Filament\Resources\NoticeResource::class,
                \App\Filament\Resources\JobPostResource::class,
                \App\Filament\Resources\MerchantResource::class,
                \App\Filament\Resources\BannerResource::class,
                \App\Filament\Resources\UpazilaResource::class,
                \App\Filament\Resources\ServiceEntryResource::class,
                \App\Filament\Resources\ProductResource::class,
                \App\Filament\Resources\OrderResource::class,
                \App\Filament\Resources\WithdrawRequestResource::class,
                \App\Filament\Resources\Events\EventResource::class,
                \App\Filament\Resources\AttractionResource::class,
                \App\Filament\Resources\BlogPostResource::class,
                \App\Filament\Resources\UserResource::class,
            ])
            ->pages([
                \App\Filament\Pages\ModeratorDashboard::class,
            ])
            ->widgets([
                AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                \App\Http\Middleware\EnsureUserIsModerator::class,
            ]);
    }
}
