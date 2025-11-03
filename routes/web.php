<?php

use Livewire\Volt\Volt;
use App\Http\Controllers\EventController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\EventExportController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Authenticated user settings (Volt)
Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__ . '/auth.php';

// Events
Route::get('/events/export', [EventController::class, 'export'])->name('events.export');

// Members
Route::get('/members/create', [MemberController::class, 'create'])->name('members.create');
Route::post('/members/store', [MemberController::class, 'store'])->name('members.store');
Route::get('/members/{member}/print', [MemberController::class, 'print'])->name('members.print');

// Admin routes
Route::prefix('admin')->group(function () {
    Route::view('/dashboard', 'admin.dashboard')->name('admin.dashboard');
    Route::view('/profile', 'admin.profile')->name('admin.profile');
    Route::view('/calendar', 'admin.calendar')->name('admin.calendar');
    Route::view('/reports', 'admin.reports')->name('admin.reports');
    Route::view('/messages', 'admin.messages')->name('admin.messages');
    Route::view('/settings', 'admin.settings')->name('admin.settings');
    Route::view('/help', 'admin.help')->name('admin.help');

    // Analytics (all use the real AnalyticsController)
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('admin.analytics');
    Route::get('/analytics/events', [AnalyticsController::class, 'events'])->name('admin.analytics.events');
    Route::get('/analytics/attendees', [AnalyticsController::class, 'attendees'])->name('admin.analytics.attendees');
    Route::get('/analytics/revenue', [AnalyticsController::class, 'revenue'])->name('admin.analytics.revenue');
    Route::get('/analytics/export', [AnalyticsController::class, 'export'])->name('admin.analytics.export');
});

// Public help page
Route::get('/help', function () {
    return view('help');
})->name('help');
Route::get('/admin/analytics', function () {
    return view('admin.analytics');
})->name('analytics');
Route::get('/events/export', [EventExportController::class, 'export'])->name('events.export');

