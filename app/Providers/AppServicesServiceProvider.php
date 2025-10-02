<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\{
    ApiResponseService,
    AuditService,
    BackupService,
    CacheService,
    CctvService,
    DashboardService,
    DashboardWidgetService,
    EventService,
    ExportService,
    FileStorageService,
    HealthCheckService,
    LoggingService,
    NotificationService,
    ReportService,
    SearchService,
    SettingsService,
    SystemMonitoringService,
    ValidationService
};

class AppServicesServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Core services
        $this->app->singleton(ApiResponseService::class);
        $this->app->singleton(AuditService::class);
        $this->app->singleton(BackupService::class);
        $this->app->singleton(CacheService::class);
        $this->app->singleton(EventService::class);
        $this->app->singleton(FileStorageService::class);
        $this->app->singleton(LoggingService::class);
        $this->app->singleton(SearchService::class);
        $this->app->singleton(SettingsService::class);
        $this->app->singleton(ValidationService::class);

        // Business services
        $this->app->singleton(CctvService::class);
        $this->app->singleton(DashboardService::class);
        $this->app->singleton(DashboardWidgetService::class);
        $this->app->singleton(ExportService::class);
        $this->app->singleton(HealthCheckService::class);
        $this->app->singleton(NotificationService::class);
        $this->app->singleton(ReportService::class);
        $this->app->singleton(SystemMonitoringService::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
