<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PosController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::prefix('pos')->name('pos.')->group(function () {
    Route::get('/', [PosController::class, 'index'])->name('index');
    Route::post('/store', [PosController::class, 'store'])->name('store');
    Route::get('/receipt/{id}', [PosController::class, 'receipt'])->name('receipt');
});