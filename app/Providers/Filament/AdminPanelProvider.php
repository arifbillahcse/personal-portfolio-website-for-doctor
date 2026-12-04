<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\Login;
use App\Filament\Support\BrandColors;
use App\Filament\Support\InitialsAvatarProvider;
use App\Filament\Widgets\AppointmentStats;
use App\Filament\Widgets\LaunchChecklistWidget;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages\Dashboard;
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

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->profile(isSimple: false)
            ->passwordReset()
            ->brandName('Dr. Mostafa Hossain — Admin')
            ->defaultAvatarProvider(InitialsAvatarProvider::class)
            ->favicon(asset('icons/icon.svg'))
            ->colors([
                'primary' => BrandColors::navy(),
                'success' => BrandColors::green(),
                'info' => Color::Blue,
                'danger' => BrandColors::red(),
                'warning' => Color::Amber,
                'gray' => Color::Slate,
            ])
            ->navigationGroups([
                NavigationGroup::make('Appointments'),
                NavigationGroup::make('Doctor profile'),
                NavigationGroup::make('Practice'),
                NavigationGroup::make('Media & reviews'),
                NavigationGroup::make('Health articles'),
                NavigationGroup::make('Settings')->collapsed(),
            ])
            ->sidebarCollapsibleOnDesktop()
            ->unsavedChangesAlerts()
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->widgets([
                AppointmentStats::class,
                LaunchChecklistWidget::class,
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
