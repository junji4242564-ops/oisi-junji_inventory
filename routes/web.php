<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StockMovementController;


Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('suppliers', SupplierController::class)->except('show');
    Route::get('/items/{item}/movements/create', [StockMovementController::class, 'create'])->name('items.movements.create');
    Route::post('/items/{item}/movements', [StockMovementController::class, 'store'])->name('items.movements.store');
        Route::get('/movements', [StockMovementController::class, 'index'])->name('movements.index');
});