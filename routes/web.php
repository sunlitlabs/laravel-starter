<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::view('/', 'welcome');

// First-run wizard: creates the first admin. The foundation.setup middleware sends every
// page here until then, and answers 404 here afterwards.
Volt::route('setup', 'pages.setup')->middleware('guest')->name('setup');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

// Admin area: "admin" comes from sunlitlabs/foundation (404 for everyone but site admins).
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Volt::route('users', 'admin.users')->name('users');
    Volt::route('settings', 'admin.settings')->name('settings');
});

require __DIR__.'/auth.php';
