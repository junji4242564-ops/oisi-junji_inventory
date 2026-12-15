<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('suppliers', SupplierController::class)->except('show');
    Route::resource('items', ItemController::class);

    Route::get('/movements', [StockMovementController::class, 'index'])->name('movements.index');
    Route::get('/items/{item}/movements/create', [StockMovementController::class, 'create'])->name('items.movements.create');
    Route::post('/items/{item}/movements', [StockMovementController::class, 'store'])->name('items.movements.store');
});
