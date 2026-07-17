<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'public.home')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware(['auth', 'active.user'])->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('can:manage-fleet')->group(function () {
        Route::resource('vehicles', VehicleController::class);
        Route::resource('customers', CustomerController::class);
    });

    Route::middleware('can:manage-rentals')->group(function () {
        Route::resource('rentals', RentalController::class)->only(['index', 'create', 'store', 'destroy']);
        Route::patch('rentals/{rental}/activate', [RentalController::class, 'activate'])->name('rentals.activate');
        Route::patch('rentals/{rental}/complete', [RentalController::class, 'complete'])->name('rentals.complete');
        Route::patch('rentals/{rental}/cancel', [RentalController::class, 'cancel'])->name('rentals.cancel');
        Route::resource('payments', PaymentController::class)->only(['index', 'create', 'store', 'destroy']);
    });

    Route::middleware('can:manage-users')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });

    Route::get('activity-logs', [ActivityLogController::class, 'index'])->middleware('can:manage-users')->name('activity.index');
});
