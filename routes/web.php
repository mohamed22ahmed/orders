<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

Route::controller(AuthController::class)
    ->group(function(){
        Route::get('/login', 'loginUser')->name('loginUser');
        Route::post('/login', 'login')->name('login');
        Route::get('/admin/dashboard', 'dashboard')->name('dashboard')->middleware('auth');
    });


Route::controller(HomeController::class)->group(function () {
    Route::get('/', 'products')->name('index');
    Route::get('/product/{id}', 'product')->name('product');
});



Route::controller(CartController::class)->prefix('api')->group(function () {
    Route::get('/cart', 'index')->name('api.cart.index');
    Route::post('/cart/add', 'add')->name('api.cart.add');
    Route::put('/cart/update/{item}', 'update')->name('api.cart.update');
    Route::delete('/cart/remove/{item}', 'remove')->name('api.cart.remove');
    Route::delete('/cart/clear', 'clear')->name('api.cart.clear');
});

Route::middleware('auth')
->prefix('admin')
->group(function () {
    Route::controller(ProductController::class)
        ->prefix('products')
        ->name('products.')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/get-products', 'getProducts')->name('getProducts');
            Route::get('/{id}', 'show')->name('show');
            Route::post('/store', 'store')->name('store');
            Route::post('/update/{id}', 'update')->name('update');
            Route::delete('/delete/{id}', 'delete')->name('delete');
        });

    Route::controller(OrderController::class)
            ->prefix('orders')
            ->name('orders.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/get-orders', 'getOrders')->name('getOrders');
                Route::get('/{id}', 'show')->name('show');
                Route::post('/update/{id}', 'update')->name('update');
            });
});
