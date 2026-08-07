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

class MerchantPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('merchant')
            ->path('merchant')
            ->login()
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
                'primary' => Color::Indigo,
            ])
            ->font('Hind Siliguri')
            ->defaultAvatarProvider(\App\Filament\AvatarProviders\CustomAvatarProvider::class)
            ->renderHook(
                'panels::head.end',
                fn (): string => '<style>
                /* Topbar logo ordering: hamburger left, brand right of it */
                .fi-topbar > nav { display: flex !important; align-items: center !important; }
                .fi-topbar-open-sidebar-btn { order: -20 !important; }
                .fi-sidebar-open-btn, button[aria-label="Open sidebar"], button[x-on\\:click*="sidebar"] { order: -20 !important; }
                .fi-topbar > nav > a.fi-brand-link { order: -10 !important; }
                .fi-header { display: none !important; margin: 0 !important; padding: 0 !important; }
                .fi-main-content { padding-top: 0.5rem !important; }
                .fi-dropdown-panel { border-radius: 1.25rem !important; border: 1px solid rgba(226, 232, 240, 0.9) !important; box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.15) !important; backdrop-filter: blur(20px) !important; padding: 0.5rem !important; }
                .fi-user-menu-trigger img, .fi-avatar, img.fi-avatar, .fi-topbar .fi-avatar { border-radius: 9999px !important; box-shadow: 0 0 0 2.5px #10b981, 0 4px 14px rgba(16, 185, 129, 0.35) !important; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important; }
                .fi-user-menu-trigger img:hover, .fi-avatar:hover, img.fi-avatar:hover { transform: scale(1.08) rotate(3deg); box-shadow: 0 0 0 3.5px #059669, 0 6px 20px rgba(16, 185, 129, 0.5) !important; }
                .fi-dropdown-header { padding: 0.875rem 1rem !important; background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(99, 102, 241, 0.06) 100%) !important; border-radius: 1rem !important; margin-bottom: 0.375rem !important; border: 1px solid rgba(16, 185, 129, 0.15) !important; }
                .fi-dropdown-list-item-button, .fi-dropdown-list-item { border-radius: 0.875rem !important; padding: 0.625rem 0.875rem !important; font-weight: 700 !important; transition: all 0.2s ease !important; }
                .fi-dropdown-list-item-button:hover, .fi-dropdown-list-item:hover { background-color: rgba(16, 185, 129, 0.1) !important; color: #059669 !important; transform: translateX(4px); }
                </style>'
            )
            ->renderHook(
                'panels::body.end',
                function (): string {
                    if (!auth()->check() || request()->is('*/login') || request()->routeIs('filament.merchant.auth.login')) {
                        return '';
                    }
                    return view('filament.merchant-notifications')->render();
                }
            )
            ->resources([
                \App\Filament\Resources\ProductResource::class,
                \App\Filament\Resources\OrderResource::class,
            ])
            ->pages([
                \App\Filament\Pages\MerchantDashboard::class,
                \App\Filament\Pages\MerchantHelpLine::class,
                \App\Filament\Pages\MerchantGuidelines::class,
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
            ]);
    }
}
