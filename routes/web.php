<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\StreamController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SettingsController;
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
Route::post('/messages/typing', [MessageController::class, 'typing'])->middleware(['auth'])->name('messages.typing');

// WhatsApp/Messenger features
Route::post('/messages/mark-read', [MessageController::class, 'markAsRead'])->middleware(['auth'])->name('messages.mark-read');
Route::put('/messages/{message}/edit', [MessageController::class, 'edit'])->middleware(['auth'])->name('messages.edit');
Route::post('/messages/reply', [MessageController::class, 'reply'])->middleware(['auth'])->name('messages.reply');
Route::post('/messages/forward', [MessageController::class, 'forward'])->middleware(['auth'])->name('messages.forward');
Route::post('/messages/{message}/pin', [MessageController::class, 'togglePin'])->middleware(['auth'])->name('messages.pin');
Route::post('/messages/{message}/reaction', [MessageController::class, 'addReaction'])->middleware(['auth'])->name('messages.reaction');
Route::delete('/messages/{message}/reaction', [MessageController::class, 'removeReaction'])->middleware(['auth'])->name('messages.remove-reaction');
Route::get('/messages/conversations', [MessageController::class, 'conversations'])->middleware(['auth'])->name('messages.conversations');
Route::post('/messages/upload-attachment', [MessageController::class, 'uploadAttachment'])->middleware(['auth'])->name('messages.upload-attachment');
Route::delete('/messages/delete-attachment', [MessageController::class, 'deleteAttachment'])->middleware(['auth'])->name('messages.delete-attachment');
Route::get('/messages/status', [MessageController::class, 'getMessageStatus'])->middleware(['auth'])->name('messages.status');

// New chat interface
Route::get('/chat', [MessageController::class, 'index'])->middleware(['auth'])->name('chat');
Route::get('/chat/conversation/{user}', [MessageController::class, 'conversation'])->middleware(['auth'])->name('chat.conversation');

// Search route
Route::get('/search', [SearchController::class, 'index'])->middleware(['auth'])->name('search.index');

// Settings routes
Route::middleware(['auth'])->group(function () {
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::get('/settings/profile', [SettingsController::class, 'profile'])->name('settings.profile');
    Route::post('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile.update');
    Route::post('/settings/system', [SettingsController::class, 'updateSystem'])->name('settings.system.update');
    Route::post('/settings/cctv', [SettingsController::class, 'updateCctv'])->name('settings.cctv.update');
    Route::post('/settings/notifications', [SettingsController::class, 'updateNotifications'])->name('settings.notifications.update');
    Route::post('/settings/maintenance', [SettingsController::class, 'updateMaintenance'])->name('settings.maintenance.update');
    Route::post('/settings/storage', [SettingsController::class, 'updateStorage'])->name('settings.storage.update');
});

// Export routes
Route::middleware(['auth'])->group(function () {
    Route::get('/export/stats', [ExportController::class, 'stats'])->name('export.stats');
    Route::get('/export/buildings', [ExportController::class, 'buildings'])->name('export.buildings');
    Route::get('/export/rooms', [ExportController::class, 'rooms'])->name('export.rooms');
    Route::get('/export/cctvs', [ExportController::class, 'cctvs'])->name('export.cctvs');
    Route::get('/export/users', [ExportController::class, 'users'])->name('export.users');
    Route::get('/export/contacts', [ExportController::class, 'contacts'])->name('export.contacts');
});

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
