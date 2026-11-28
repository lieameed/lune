<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CustomOrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RouteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('pages.index');
});

Route::name('pages.')->prefix('pages')->group(function () {
    Route::get('/', [RouteController::class, 'index'])->name('index');

    Route::get('/about-us', [RouteController::class, 'aboutUs'])->name('about-us');

    Route::middleware(['auth', 'can:manage-catalogue'])->group(function () {
        Route::get('/add', [RouteController::class, 'add'])->name('add');
        Route::post('/catalogue', [ProductController::class, 'store'])->name('products.store');
    });

    Route::get('/catalogue', [RouteController::class, 'catalogue'])->name('catalogue');

    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [CartController::class, 'pay'])->name('checkout.pay');
    Route::post('/checkout/direct/{product}', [CartController::class, 'beginDirectCheckout'])->name('checkout.direct');

    Route::get('/detail/{product}', [RouteController::class, 'detail'])->name('detail');

    Route::get('/history', [RouteController::class, 'history'])->name('history');

    Route::get('/login', [RouteController::class, 'login'])->middleware('guest')->name('login');

    Route::get('/reserve', [RouteController::class, 'reserve'])->name('reserve');
    Route::post('/reserve', [CustomOrderController::class, 'store'])->name('reserve.submit');

    Route::get('/signup', [RouteController::class, 'signUp'])->middleware('guest')->name('signup');

    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/items/{product}', [CartController::class, 'add'])->name('cart.items.store');
    Route::patch('/cart/items/{product}', [CartController::class, 'update'])->name('cart.items.update');
    Route::delete('/cart/items/{product}', [CartController::class, 'remove'])->name('cart.items.destroy');
    Route::post('/cart/checkout', [CartController::class, 'beginCheckout'])->name('cart.checkout');
});

Route::middleware('guest')->group(function () {
    Route::redirect('/login', '/pages/login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
