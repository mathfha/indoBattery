<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Dashboard;
use App\Filament\Resources\Invoices\InvoiceResource;
use App\Filament\Widgets\SalesChartWidget;
use App\Filament\Widgets\StoreStatsOverview;
use App\Filament\Widgets\TopBrandsChartWidget;
use App\Http\Middleware\RedirectTeknisiToInvoices;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\View\View;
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
            ->homeUrl(static fn (): string => auth()->user()?->isTeknisi() ? InvoiceResource::getUrl('index') : Dashboard::getUrl())
            ->login()
            ->globalSearch(false)
            ->darkMode(false)
            ->brandName('INDOBATTERY Admin')
            ->brandLogo(asset('images/logo/indobattery-logo-dark.svg'))
            ->darkModeBrandLogo(asset('images/logo/indobattery-logo-dark.svg'))
            ->brandLogoHeight('1.8rem')
            ->favicon(asset('images/logo/indobattery-mark.svg'))
            ->font('Inter')
            ->colors([
                'primary' => Color::hex('#1D4ED8'),
                'warning' => Color::hex('#F5BE2E'),
                'danger' => Color::hex('#DC2626'),
                'success' => Color::hex('#15803D'),
                'gray' => Color::Slate,
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                static fn (): View => view('filament.custom-theme'),
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                StoreStatsOverview::class,
                SalesChartWidget::class,
                TopBrandsChartWidget::class,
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
                RedirectTeknisiToInvoices::class,
            ]);
    }
}
