<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ItemStatusController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public welcome page
Route::get('/', function () {
    return redirect()->route('login');
});

// Authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard (accessible by all authenticated users)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile management (Breeze default)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Items (accessible by both Super Admin and Admin)
    Route::resource('items', ItemController::class);

    // Item Status Update (accessible by both roles)
    Route::get('/items/{item}/status', [ItemStatusController::class, 'edit'])->name('items.status.edit');
    Route::put('/items/{item}/status', [ItemStatusController::class, 'update'])->name('items.status.update');

    // Admin Management (Super Admin only - protected by Gate in controller)
    Route::resource('admins', AdminController::class)->except(['show']);

    // Categories (Super Admin only - protected by Policy in controller)
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Activity Logs (Super Admin only - protected by Gate in controller)
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
});

require __DIR__.'/auth.php';

