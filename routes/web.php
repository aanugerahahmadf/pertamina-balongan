<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use App\Http\Controllers\StreamController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\MessageController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('maps', 'maps')->name('maps');
Route::get('/map-data', [MapController::class, 'data'])->name('map.data');
Route::get('/location-data', [MapController::class, 'locationData'])->name('location.data');
Route::view('location', 'location')->name('location');
Route::view('contact', 'contact')->name('contact');
Route::view('notifications', 'notifications')->name('notifications');
Route::get('messages', [MessageController::class, 'index'])->name('messages');
Route::post('messages', [MessageController::class, 'store'])->middleware(['auth'])->name('messages.store');

// Streaming endpoints
Route::post('/stream/{cctv}/start', [StreamController::class, 'start'])->name('stream.start');
Route::post('/stream/{cctv}/stop', [StreamController::class, 'stop'])->name('stream.stop');

// Exports
Route::get('/export/buildings', [ExportController::class, 'buildings'])->name('export.buildings');
Route::get('/export/rooms', [ExportController::class, 'rooms'])->name('export.rooms');
Route::get('/export/cctvs', [ExportController::class, 'cctvs'])->name('export.cctvs');
Route::get('/export/users', [ExportController::class, 'users'])->name('export.users');
Route::get('/export/contacts', [ExportController::class, 'contacts'])->name('export.contacts');
Route::get('/export/stats', [ExportController::class, 'stats'])->name('export.stats');

// Simple notifications feed (can be replaced by proper API)
Route::get('/api/notifications', function () {
    $items = \App\Models\Notification::latest()->limit(50)->get(['id','type','data','created_at'])
        ->map(fn($n) => [
            'id' => $n->id,
            'type' => $n->type,
            'message' => $n->data['message'] ?? null,
            'created_at' => optional($n->created_at)->toDateTimeString(),
        ]);
    return response()->json(['items' => $items]);
});

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});

require __DIR__.'/auth.php';
