<?php

use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\GearController;
use App\Http\Controllers\Api\RentalController;
use App\Http\Controllers\Api\StatsController;
use Illuminate\Support\Facades\Route;

Route::get('/gears', [GearController::class, 'index']);
Route::get('/gears/{id}', [GearController::class, 'show']);
Route::post('/gears', [GearController::class, 'store']);
Route::put('/gears/{id}', [GearController::class, 'update']);
Route::delete('/gears/{id}', [GearController::class, 'destroy']);

Route::get('/customers', [CustomerController::class, 'index']);
Route::get('/customers/{id}', [CustomerController::class, 'show']);

Route::get('/rentals', [RentalController::class, 'index']);
Route::post('/rentals', [RentalController::class, 'store']);
Route::put('/rentals/{id}/kembalikan', [RentalController::class, 'kembalikan']);

Route::get('/stats', [StatsController::class, 'index']);