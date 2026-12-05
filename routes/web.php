<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/health', fn () => response()->json([
    'status' => 'OK',
    'service' => 'Online Store API',
    'timestamp' => now(),
]));

Route::prefix('catalog')->name('catalog.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::post('/', [ProductController::class, 'store'])
        ->middleware('product.access')
        ->name('store');
    Route::get('/{id}', [ProductController::class, 'show'])->whereNumber('id')->name('show');
});

Route::get('/orders/summary', [OrderController::class, 'summary'])->name('orders.summary');
