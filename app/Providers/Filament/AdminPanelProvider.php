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
use Filament\Actions\Action;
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
            /** @var \Illuminate\Contracts\Auth\Guard $auth */
            $auth = auth();
            if ($auth && $auth->check()) {
                /** @var \App\Models\User|null $user */
                $user = $auth->user();
                if ($user) {
                    $unread = UiNotification::where('user_id', $user->getKey())->whereNull('read_at')->count();
                }
            }
        } catch (\Throwable $e) {
            $unread = 0;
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
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                DashboardStats::class,
                CctvStatusChart::class,
                CctvOperationalTable::class,
                OfflineAlerts::class,
            ])
            ->userMenuItems([
                Action::make('messages')
                    ->label('Messages')
                    ->icon('heroicon-o-chat-bubble-oval-left')
                    ->url(fn () => route('messages')),
                Action::make('notifications')
                    ->label(fn () => 'Notifications' . ($unread > 0 ? " ({$unread})" : ''))
                    ->icon('heroicon-o-bell')
                    ->url(fn () => route('notifications')),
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
