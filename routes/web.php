<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

// Product CRUD
Route::resource('products', ProductController::class);

// Supplier CRUD
Route::resource('suppliers', SupplierController::class);

// Order CRUD
Route::resource('orders', OrderController::class);
