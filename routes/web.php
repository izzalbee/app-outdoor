<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GearController;
use App\Http\Controllers\RentalController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('gears', GearController::class);
    Route::resource('customers', CustomerController::class);

    Route::get('/rentals/report', [RentalController::class, 'report'])->name('rentals.report');
    Route::resource('rentals', RentalController::class);
    Route::put('/rentals/{id}/kembalikan', [RentalController::class, 'kembalikan'])
        ->name('rentals.kembalikan');

    Route::middleware(['admin'])->group(function () {
        Route::resource('categories', CategoryController::class)->except(['show']);
    });
});