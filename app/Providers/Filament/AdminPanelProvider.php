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
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        // return $panel
        //     ->default()
        //     ->id('admin')
        //     ->path('admin')
        //     ->login()
        //     ->colors([
        //         'primary' => Color::Amber,
        //     ])
        //     ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
        //     ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
        //     ->pages([
        //         Dashboard::class,
        //     ])
        //     ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
        //     ->widgets([
        //         AccountWidget::class,
        //         FilamentInfoWidget::class,
        //     ])
        //     ->middleware([
        //         EncryptCookies::class,
        //         AddQueuedCookiesToResponse::class,
        //         StartSession::class,
        //         AuthenticateSession::class,
        //         ShareErrorsFromSession::class,
        //         VerifyCsrfToken::class,
        //         SubstituteBindings::class,
        //         DisableBladeIconComponents::class,
        //         DispatchServingFilamentEvent::class,
        //     ])
        //     ->authMiddleware([
        //         Authenticate::class,
        //     ]);

        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            // 1. تغيير اسم البراند (سيختفي شعار Filament ويظهر هذا النص)
            ->brandName('TechnoPlus')
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            // 2. تعديل هذه المصفوفة لإخفاء Widgets المعلومات الافتراضية
            ->widgets([
                // حذفنا AccountWidget و FilamentInfoWidget (رابط التوثيق)
                // إذا أردت أن يظهر الـ Widget الخاص بك هنا حصراً:
                \App\Filament\Widgets\StatsOverview::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
