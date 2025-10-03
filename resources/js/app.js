import Echo from 'laravel-echo';

window.Echo = new Echo({
	broadcaster: 'reverb',
	key: import.meta.env.VITE_REVERB_APP_KEY,
	wsHost: import.meta.env.VITE_REVERB_HOST,
	wsPort: import.meta.env.VITE_REVERB_PORT ?? 80,
	wssPort: import.meta.env.VITE_REVERB_PORT ?? 443,
	forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'https') === 'https',
	enabledTransports: ['ws', 'wss'],
});

// CCTV status updates (support both channel/event variants)
try {
	window.Echo.channel('cctv-monitoring')
		.listen('.cctv.status.updated', (e) => {
			window.dispatchEvent(new CustomEvent('cctv-status', { detail: e }));
		})
		.listen('.CctvStatusUpdated', (e) => {
			window.dispatchEvent(new CustomEvent('cctv-status', { detail: e }));
		});
} catch (_) {}

// Backward compatibility channel (if used elsewhere)
try {
	window.Echo.channel('cctv-status')
		.listen('.CctvStatusUpdated', (e) => {
			window.dispatchEvent(new CustomEvent('cctv-status', { detail: e }));
		});
} catch (_) {}

// System metrics for dashboard widgets
try {
	window.Echo.channel('dashboard-monitoring')
		.listen('.system.metrics.updated', (e) => {
			window.dispatchEvent(new CustomEvent('dashboard-metrics', { detail: e }));
		})
		.listen('.SystemMetricsUpdated', (e) => {
			window.dispatchEvent(new CustomEvent('dashboard-metrics', { detail: e }));
		});
} catch (_) {}

// Emergency alerts
try {
	window.Echo.channel('emergency-alerts')
		.listen('.emergency.alert', (e) => {
			window.dispatchEvent(new CustomEvent('emergency-alert', { detail: e }));
		});
} catch (_) {}

// Maps/location CRUD updates from admin panel
try {
	window.Echo.channel('maps-updates')
		.listen('.maps.data.changed', () => {
			// poke UI to refetch map/location data
			window.dispatchEvent(new CustomEvent('maps-data-changed'));
		});
} catch (_) {}

// Private user channels: messages and notifications
try {
    if (window && window.AppUserId) {
    window.Echo.private(`user.${window.AppUserId}`)
        .listen('.message.sent', (e) => {
            window.dispatchEvent(new CustomEvent('realtime-message', { detail: e }));
        })
        .listen('.notification.created', (e) => {
            window.dispatchEvent(new CustomEvent('realtime-notification', { detail: e }));
        });
    }
} catch (_) {}

