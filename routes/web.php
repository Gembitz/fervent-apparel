<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/collections/{category?}', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

// Men's Collection — tampilan saja, belum terhubung database
Route::get('/men', function () {
    return view('layout.age.men');
})->name('men.index');

// Collections Page — tampilan saja, belum terhubung database
Route::get('/collections-page', function () {
    return view('layout.age.collections');
})->name('collections.index');

// Auth pages (tampilan saja, belum terhubung database)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('forgot-password');

// Profile & Order/Location Management (tampilan saja, belum terhubung database)
Route::get('/profile', function () {
    return view('auth.profile');
})->name('profile');
