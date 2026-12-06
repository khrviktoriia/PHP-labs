<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::resource('catalog', ProductController::class);
Route::resource('categories', CategoryController::class);
Route::resource('tags', TagController::class);
