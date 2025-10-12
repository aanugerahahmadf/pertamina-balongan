<?php

namespace App\Http\Controllers;

use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    protected SettingsService $settingsService;

    public function __construct(SettingsService $settingsService)
    {
        $this->settingsService = $settingsService;
    }

    /**
     * Display the settings dashboard
     */
    public function index(): View
    {
        $settings = [
            'system' => $this->settingsService->getSystemSettings(),
            'cctv' => $this->settingsService->getCctvSettings(),
            'notifications' => $this->settingsService->getNotificationSettings(),
            'maintenance' => $this->settingsService->getMaintenanceSettings(),
            'storage' => $this->settingsService->getStorageSettings(),
        ];

        return view('settings.index', compact('settings'));
    }

    /**
     * Display the user profile settings
     */
    public function profile(): View
    {
        return view('settings.profile');
    }

    /**
     * Update user profile
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . auth()->id(),
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = auth()->user();
        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $avatarPath;
        }

        $user->save();

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    /**
     * Update system settings
     */
    public function updateSystem(Request $request): RedirectResponse
    {
        $request->validate([
            'app_name' => 'required|string|max:255',
            'app_description' => 'nullable|string',
            'timezone' => 'required|string|max:50',
            'date_format' => 'required|string|max:20',
            'time_format' => 'required|string|max:20',
            'locale' => 'required|string|max:10',
        ]);

        $this->settingsService->updateSettings([
            'app_name' => $request->app_name,
            'app_description' => $request->app_description,
            'timezone' => $request->timezone,
            'date_format' => $request->date_format,
            'time_format' => $request->time_format,
            'locale' => $request->locale,
        ]);

        return redirect()->back()->with('success', 'System settings updated successfully.');
    }

    /**
     * Update CCTV settings
     */
    public function updateCctv(Request $request): RedirectResponse
    {
        $request->validate([
            'cctv_default_stream_port' => 'required|integer|min:1|max:65535',
            'cctv_default_fps' => 'required|integer|min:1|max:120',
            'cctv_default_resolution' => 'required|string|max:50',
            'cctv_stream_check_interval' => 'required|integer|min:30',
            'cctv_offline_alert_threshold' => 'required|integer|min:30',
        ]);

        $this->settingsService->updateSettings([
            'cctv_default_stream_port' => $request->cctv_default_stream_port,
            'cctv_default_fps' => $request->cctv_default_fps,
            'cctv_default_resolution' => $request->cctv_default_resolution,
            'cctv_stream_check_interval' => $request->cctv_stream_check_interval,
            'cctv_offline_alert_threshold' => $request->cctv_offline_alert_threshold,
        ]);

        return redirect()->back()->with('success', 'CCTV settings updated successfully.');
    }

    /**
     * Update notification settings
     */
    public function updateNotifications(Request $request): RedirectResponse
    {
        $this->settingsService->updateSettings([
            'notifications_email' => $request->has('notifications_email'),
            'notifications_slack' => $request->has('notifications_slack'),
            'notifications_discord' => $request->has('notifications_discord'),
            'notifications_alert_severities' => $request->notifications_alert_severities ?? [],
        ]);

        return redirect()->back()->with('success', 'Notification settings updated successfully.');
    }

    /**
     * Update maintenance settings
     */
    public function updateMaintenance(Request $request): RedirectResponse
    {
        $request->validate([
            'maintenance_preventive_interval' => 'required|integer|min:86400',
            'maintenance_notification_days' => 'required|integer|min:1',
            'maintenance_contact_email' => 'nullable|email',
        ]);

        $this->settingsService->updateSettings([
            'maintenance_preventive_interval' => $request->maintenance_preventive_interval,
            'maintenance_notification_days' => $request->maintenance_notification_days,
            'maintenance_contact_email' => $request->maintenance_contact_email,
        ]);

        return redirect()->back()->with('success', 'Maintenance settings updated successfully.');
    }

    /**
     * Update storage settings
     */
    public function updateStorage(Request $request): RedirectResponse
    {
        $request->validate([
            'storage_recording_path' => 'required|string|max:255',
            'storage_max_percentage' => 'required|integer|min:1|max:100',
            'storage_auto_archive_days' => 'required|integer|min:1',
            'storage_delete_old_days' => 'required|integer|min:1',
        ]);

        $this->settingsService->updateSettings([
            'storage_recording_path' => $request->storage_recording_path,
            'storage_max_percentage' => $request->storage_max_percentage,
            'storage_auto_archive_days' => $request->storage_auto_archive_days,
            'storage_delete_old_days' => $request->storage_delete_old_days,
        ]);

        return redirect()->back()->with('success', 'Storage settings updated successfully.');
    }
}
