<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\VarianSkuController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/collections/{category?}', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

// Men's Collection — tampilan saja, belum terhubung database
Route::get('/men', function () {
    return view('layout.age.men');
})->name('men.index');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ─── Admin Dashboard (frontend only, tanpa backend) ───
Route::prefix('admin')->group(function () {
    Route::get('/', function () { return redirect('/admin/products'); });
    Route::get('/products', function () { return view('admin.products.index'); })->name('admin.products.index');
    Route::get('/products/create', function () { return view('admin.products.create'); })->name('admin.products.create');
    Route::get('/products/{id}', function () { return view('admin.products.show'); })->name('admin.products.show');
    Route::get('/products/{id}/edit', function () { return view('admin.products.edit'); })->name('admin.products.edit');

    // Pengelolaan Stok & Varian
    Route::get('/variants', [VarianSkuController::class, 'index'])->name('admin.variants.index');
    Route::get('/variants/create', [VarianSkuController::class, 'create'])->name('admin.variants.create');
});

