<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/', function () {
    return view('welcome');
});

// ===== Common "dashboard" used by the nav/logo =====
// Redirects to the correct role dashboard after login
Route::get('/dashboard', function () {
    $user = auth()->user();

    // If using Spatie roles:
    if (method_exists($user, 'hasRole')) {
        if ($user->hasRole('admin'))  return redirect()->route('admin.dashboard');
        if ($user->hasRole('seller')) return redirect()->route('seller.dashboard');
        if ($user->hasRole('buyer'))  return redirect()->route('buyer.dashboard');
    }

    // Fallback: show a neutral dashboard/view if no role
    return view('dashboard'); // create resources/views/dashboard.blade.php if you don't have it
})->middleware('auth')->name('dashboard');

// ===== Role dashboards =====
Route::middleware(['auth'])->group(function () {
    // If you have Spatie permission, add ->middleware('role:admin') etc. to lock down access.
    Route::get('/admin/dashboard', fn() => view('admin.dashboard'))
    ->middleware('admin')
    ->name('admin.dashboard');

Route::get('/seller/dashboard', fn() => view('seller.dashboard'))
    ->middleware('seller')
    ->name('seller.dashboard');

Route::get('/buyer/dashboard', fn() => view('buyer.dashboard'))
    ->middleware('buyer')
    ->name('buyer.dashboard');

});

// Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
