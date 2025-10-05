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
use App\Filament\Widgets\DashboardStats;
use App\Filament\Widgets\CctvStatusChart;
use App\Filament\Widgets\CctvOperationalTable;
use App\Filament\Widgets\OfflineAlerts;
use Filament\Navigation\MenuItem;
use App\Models\Notification as UiNotification;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use App\Http\Middleware\EnsureSuperAdmin;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        $unread = 0;
        try {
            if (auth()->check()) {
                $unread = UiNotification::where('user_id', auth()->id())->whereNull('read_at')->count();
            }
        } catch (\Throwable $e) {
            $unread = 0;
        }

        // Resolve URLs safely even during CLI (when routes may not be available)
        $messagesUrl = url('/messages');
        $notificationsUrl = url('/notifications');
        try {
            $messagesUrl = route('messages');
        } catch (\Throwable $e) {
            // ignore
        }
        try {
            $notificationsUrl = route('notifications');
        } catch (\Throwable $e) {
            // ignore
        }

        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->registration()
            ->passwordReset()
            ->emailVerification()
            ->emailChangeVerification()
            ->profile()
            ->brandName('Kilang Pertamina Internasional')
            ->colors([
                'danger' => Color::Rose,
                'gray' => Color::Gray,
                'info' => Color::Blue,
                'primary' => Color::Indigo,
                'success' => Color::Emerald,
                'warning' => Color::Orange,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                DashboardStats::class,
                CctvStatusChart::class,
                CctvOperationalTable::class,
                OfflineAlerts::class,
            ])
            ->userMenuItems([
                MenuItem::make()
                    ->label('Messages')
                    ->icon('heroicon-o-chat-bubble-oval-left')
                    ->url($messagesUrl),
                MenuItem::make()
                    ->label('Notifications' . ($unread > 0 ? " ({$unread})" : ''))
                    ->icon('heroicon-o-bell')
                    ->url($notificationsUrl),
            ])
            ->navigationGroups([
                'Infrastructure',
                'Communication',
                'Administration',
            ])
            ->databaseNotifications()
            ->databaseNotificationsPolling('30s')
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
                EnsureSuperAdmin::class,
            ]);
    }
}
