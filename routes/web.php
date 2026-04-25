<?php

use App\Http\Controllers\MenuController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;

Route::get('/', [MenuController::class, 'index']);

Route::get('/cart', [CartController::class, 'index']);
Route::get('/add/{id}', [CartController::class, 'add']);

Route::get('/checkout', [CheckoutController::class, 'index']);
Route::post('/checkout', [CheckoutController::class, 'process']);
