<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\StreamController;

// Web routes (Livewire / Volt Starter Kit style)
Route::get('/', function () { return view('welcome'); })->name('home');
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
Route::view('/maps', 'maps')->middleware(['auth'])->name('maps');
Route::view('/locations', 'location')->middleware(['auth'])->name('locations');
Route::view('/contact', 'contact')->middleware(['auth'])->name('contact');
Route::view('/notifications', 'notifications')->middleware(['auth'])->name('notifications');
Route::get('/messages', [MessageController::class, 'index'])->middleware(['auth'])->name('messages');
Route::post('/messages', [MessageController::class, 'store'])->middleware(['auth'])->name('messages.store');

// Map data endpoints (consumed by UI)
Route::middleware(['auth'])->group(function () {
    Route::get('/map-data', [MapController::class, 'data'])->name('maps.data');
    Route::get('/location-data', [MapController::class, 'locationData'])->name('locations.data');
    // Streaming controls used by UI (maps/location)
    Route::post('/stream/{cctv}/start', [StreamController::class, 'start'])->name('stream.start');
    Route::post('/stream/{cctv}/stop', [StreamController::class, 'stop'])->name('stream.stop');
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