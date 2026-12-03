<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('home');
});

Route::get('/products', [ProductController::class, 'index']);

Route::get('/product-detail', function () {
    return view('products.detail');
});

Route::view('/product-added', 'products.product-added');

Route::view('/cart','products.cart');

Route::view('/payment-location', 'products.payment-location');
Route::view('/payment-method', 'products.payment-method');
Route::view('/payment-instruction', 'products.payment-instruction');
Route::view('/queue', 'products.queue');
Route::get('/panduan', function () {
    return view('products.guide');
});
