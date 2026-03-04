<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('products.index');
});

Route::resource('products', App\Http\Controllers\ProductController::class);
Route::resource('suppliers', App\Http\Controllers\SupplierController::class);
Route::resource('stock_entries', App\Http\Controllers\StockEntryController::class);
