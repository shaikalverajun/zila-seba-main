<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use SpyApp\ThemeEdinburgh\ThemeEdinburghPlugin;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->profile()
            ->favicon(\App\Models\Setting::get('site_favicon') ? \Storage::url(\App\Models\Setting::get('site_favicon')) : asset('favicon.ico'))
            ->defaultAvatarProvider(\App\Filament\AvatarProviders\CustomAvatarProvider::class)
            ->colors([
                'primary' => Color::Emerald,
                'danger' => Color::Rose,
                'warning' => Color::Amber,
                'info' => Color::Blue,
                'success' => Color::Emerald,
                'gray' => Color::Slate,
            ])
            ->font('Hind Siliguri')
            ->brandName('Zila Seba BD')
            ->brandLogo(fn () => view('filament.logo'))
            ->brandLogoHeight('3rem')
            ->sidebarCollapsibleOnDesktop()
            ->collapsibleNavigationGroups(true)
            ->globalSearch()
            ->databaseNotifications()
            ->databaseNotificationsPolling('60s')
            ->navigationGroups([
                \Filament\Navigation\NavigationGroup::make()
                    ->label('MARKETPLACE & COMMERCE')
                    ->extraSidebarAttributes(['class' => 'nav-group-commerce']),
                \Filament\Navigation\NavigationGroup::make()
                    ->label('COMMUNITY CORNER'),
                \Filament\Navigation\NavigationGroup::make()
                    ->label('CONTENT MANAGEMENT'),
                \Filament\Navigation\NavigationGroup::make()
                    ->label('SERVICE DIRECTORY'),
                \Filament\Navigation\NavigationGroup::make()
                    ->label('JOB PORTAL'),
                \Filament\Navigation\NavigationGroup::make()
                    ->label('LOCATION DATABASE'),
                \Filament\Navigation\NavigationGroup::make()
                    ->label('SECURITY & ACCESS'),
                \Filament\Navigation\NavigationGroup::make()
                    ->label('SYSTEM CONFIG'),
                \Filament\Navigation\NavigationGroup::make()
                    ->label('Support'),
            ])
            ->maxContentWidth('Screen2xl')
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->plugin(ThemeEdinburghPlugin::make())
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->pages([
                Dashboard::class,
                \App\Filament\Pages\ManageSettings::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                // We remove default widgets to allow custom Dashboard hierarchy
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
