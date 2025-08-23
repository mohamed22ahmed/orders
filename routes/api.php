<?php

use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

Route::controller(CartController::class)->prefix('cart')->group(function () {
    Route::get('/', 'index')->name('api.cart.index');
    Route::post('/add', 'add')->name('api.cart.add');
    Route::put('/update/{item}', 'update')->name('api.cart.update');
    Route::delete('/remove/{item}', 'remove')->name('api.cart.remove');
    Route::delete('/clear', 'clear')->name('api.cart.clear');
});

