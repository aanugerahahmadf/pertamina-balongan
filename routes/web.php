<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\StreamController;
use App\Http\Controllers\SearchController;
use Livewire\Volt\Volt;

// Web routes (Livewire / Volt Starter Kit style)
Route::get('/', function () { return view('welcome'); })->name('home');
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
Route::view('/maps', 'maps')->middleware(['auth'])->name('maps');
Route::view('/locations', 'location')->middleware(['auth'])->name('locations');
Route::view('/contact', 'contact')->middleware(['auth'])->name('contact');
Route::view('/notifications', 'notifications')->middleware(['auth'])->name('notifications');

// New UI pages for Rooms & CCTV lists
Route::view('/rooms', 'rooms')->middleware(['auth'])->name('rooms');
Route::view('/cctv', 'cctv-list')->middleware(['auth'])->name('cctv.list');
Route::get('/cctv/stream/{cctv}', [StreamController::class, 'showLiveStream'])->middleware(['auth'])->name('cctv.stream');

Route::get('/messages', [MessageController::class, 'index'])->middleware(['auth'])->name('messages');
Route::get('/messages/conversation/{user}', [MessageController::class, 'conversation'])->middleware(['auth'])->name('messages.conversation');
Route::post('/messages', [MessageController::class, 'store'])->middleware(['auth'])->name('messages.store');
Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->middleware(['auth'])->name('messages.destroy');

// Search route
Route::get('/search', [SearchController::class, 'index'])->middleware(['auth'])->name('search.index');

// Map data endpoints (consumed by UI)
Route::middleware(['auth'])->group(function () {
    Route::get('/map-data', [MapController::class, 'data'])->name('maps.data');
    Route::get('/location-data', [MapController::class, 'locationData'])->name('locations.data');
    // Streaming controls used by UI (maps/location)
    Route::post('/stream/{cctv}/start', [StreamController::class, 'start'])->name('stream.start');
    Route::post('/stream/{cctv}/stop', [StreamController::class, 'stop'])->name('stream.stop');
    Route::post('/stream/{cctv}/snapshot', [StreamController::class, 'snapshot'])->name('stream.snapshot');
    Route::post('/stream/{cctv}/record', [StreamController::class, 'record'])->name('stream.record');
});

// Exports
Route::middleware(['auth'])->group(function () {
    Route::get('/export/stats', [ExportController::class, 'stats'])->name('export.stats');
    Route::get('/export/buildings', [ExportController::class, 'buildings'])->name('export.buildings');
    Route::get('/export/rooms', [ExportController::class, 'rooms'])->name('export.rooms');
    Route::get('/export/cctvs', [ExportController::class, 'cctvs'])->name('export.cctvs');
    Route::get('/export/users', [ExportController::class, 'users'])->name('export.users');
    Route::get('/export/contacts', [ExportController::class, 'contacts'])->name('export.contacts');
});

require __DIR__ . '/auth.php';

// Settings (Volt) - authenticated
Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
    Volt::route('settings/otp', 'settings.otp.index')->name('settings.otp');
});
