<?php

use App\Http\Controllers\AdminKategoriController;
use App\Http\Controllers\AdminPelangganController;
use App\Http\Controllers\AdminPesananController;
use App\Http\Controllers\AdminReturController;
use App\Http\Controllers\AlamatPengirimanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DecartTryOnController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RajaOngkirController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\VarianSkuController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Storefront Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sale', [SaleController::class, 'index'])->name('sale.index');
Route::get('/new-release', [ProductController::class, 'index'])
    ->defaults('category', 'new-release')
    ->name('new-release.index');
Route::get('/collections/{category?}', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/men', fn () => view('layout.age.men'))->name('men.index');
Route::get('/collections-page', fn () => view('layout.age.collections'))->name('collections.index');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

<<<<<<< HEAD
// Men's Collection
Route::get('/men', [ProductController::class, 'men'])->name('men.index');

// Collections Page
Route::get('/collections-page', [HomeController::class, 'collectionsPage'])->name('collections.index');

// Autentikasi
=======
/*
|--------------------------------------------------------------------------
| Virtual Try-On AI (Decart Lucy V-TON Ephemeral Client Tokens)
|--------------------------------------------------------------------------
*/
Route::get('/tryon/decart/status', [DecartTryOnController::class, 'status'])->name('tryon.decart.status');
Route::post('/tryon/decart/token', [DecartTryOnController::class, 'token'])
    ->middleware('throttle:20,1')
    ->name('tryon.decart.token');

/*
|--------------------------------------------------------------------------
| Guest Authentication & Password Recovery Routes
|--------------------------------------------------------------------------
*/
>>>>>>> 71a9c440aa3728717a19a681ca6e72de89f2171e
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    // Google OAuth Login
    Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

    // Alur Lupa & Reset Password Berbasis OTP
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::get('/forgot-password/direct', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('forgot-password');
    Route::post('/forgot-password/otp', [ForgotPasswordController::class, 'sendOtp'])->name('password.otp.send');
    Route::get('/forgot-password/verify-otp', [ForgotPasswordController::class, 'showOtpForm'])->name('password.otp.form');
    Route::post('/forgot-password/verify-otp', [ForgotPasswordController::class, 'verifyOtp'])->name('password.otp.verify');
    Route::get('/reset-password', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset.form');
    Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Email Verification & Authenticated Customer Routes
|--------------------------------------------------------------------------
*/
Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail'])
    ->middleware(['signed', 'throttle:6,1'])
    ->name('verification.verify');

Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [AuthController::class, 'showVerificationNotice'])->name('verification.notice');
    Route::post('/email/verification-notification', [AuthController::class, 'resendVerificationEmail'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');

    // Buku Alamat Pengiriman Pelanggan (CRUD)
    Route::prefix('alamat-pengiriman')->name('alamat.')->group(function () {
        Route::get('/', [AlamatPengirimanController::class, 'index'])->name('index');
        Route::post('/', [AlamatPengirimanController::class, 'store'])->name('store');
        Route::get('/{id}', [AlamatPengirimanController::class, 'show'])->name('show');
        Route::put('/{id}', [AlamatPengirimanController::class, 'update'])->name('update');
        Route::patch('/{id}', [AlamatPengirimanController::class, 'update'])->name('patch');
        Route::delete('/{id}', [AlamatPengirimanController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/set-utama', [AlamatPengirimanController::class, 'setUtama'])->name('set-utama');
        Route::post('/{id}/utama', [AlamatPengirimanController::class, 'setUtama'])->name('utama');
    });

    // Cart Actions & Checkout Flow
    Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart/update', [CartController::class, 'updateCart'])->name('cart.update');
    Route::post('/cart/remove', [CartController::class, 'removeFromCart'])->name('cart.remove');

    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/process', [CheckoutController::class, 'store'])->name('checkout.process');
    Route::get('/checkout/status/{id}', [CheckoutController::class, 'checkStatus'])->name('checkout.status');
    Route::get('/checkout/success/{id?}', [CheckoutController::class, 'success'])->name('checkout.success');

    // Konfirmasi Pesanan Diterima & Retur Barang / Pengembalian Dana
    Route::post('/orders/{id}/confirm-received', [ReturnController::class, 'confirmReceived'])->name('orders.confirm-received');
    Route::post('/orders/{id}/return', [ReturnController::class, 'store'])->name('orders.return.store');
    Route::patch('/returns/{id}/tracking', [ReturnController::class, 'updateTracking'])->name('returns.tracking.update');

    // Ulasan Produk (Wajib Login & Sudah Membeli Produk)
    Route::post('/products/{id}/reviews', [UlasanController::class, 'store'])->name('products.reviews.store');
});

<<<<<<< HEAD
// ─── Owner & Admin: Laporan Keuangan & Statistik Penjualan (Terproteksi Auth + Admin) ───
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/reports', [LaporanController::class, 'index'])->name('admin.reports.index');
    Route::get('/admin/reports/export/excel', [LaporanController::class, 'exportExcel'])->name('admin.reports.export.excel');
    Route::get('/admin/reports/export/pdf', [LaporanController::class, 'exportPdf'])->name('admin.reports.export.pdf');
    Route::get('/owner/reports', [LaporanController::class, 'index'])->name('owner.reports.index');
});
=======
/*
|--------------------------------------------------------------------------
| Owner & Admin: Financial Reports & Sales Statistics
|--------------------------------------------------------------------------
*/
Route::get('/admin/reports', [LaporanController::class, 'index'])->name('admin.reports.index');
Route::get('/admin/reports/export/excel', [LaporanController::class, 'exportExcel'])->name('admin.reports.export.excel');
Route::get('/admin/reports/export/pdf', [LaporanController::class, 'exportPdf'])->name('admin.reports.export.pdf');
Route::get('/owner/reports', [LaporanController::class, 'index'])->name('owner.reports.index');
>>>>>>> 71a9c440aa3728717a19a681ca6e72de89f2171e

/*
|--------------------------------------------------------------------------
| Admin Dashboard & Backoffice Management
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
<<<<<<< HEAD
    Route::get('/', [ProdukController::class, 'dashboard']);
=======
    Route::get('/', fn () => redirect()->route('admin.products.index'));
>>>>>>> 71a9c440aa3728717a19a681ca6e72de89f2171e

    // Manajemen Produk & Diskon
    Route::resource('products', ProdukController::class)->names([
        'index'   => 'admin.products.index',
        'create'  => 'admin.products.create',
        'store'   => 'admin.products.store',
        'show'    => 'admin.products.show',
        'edit'    => 'admin.products.edit',
        'update'  => 'admin.products.update',
        'destroy' => 'admin.products.destroy',
    ]);
    Route::apiResource('produk', ProdukController::class)->names('admin.produk');
    Route::patch('/products/{id}/discount', [ProdukController::class, 'updateDiscount'])->name('admin.products.discount');
    Route::post('/products/{id}/discount', [ProdukController::class, 'updateDiscount']);

    // Pengelolaan Stok & Varian SKU
    Route::get('/variants', [VarianSkuController::class, 'index'])->name('admin.variants.index');
    Route::get('/variants/create', [VarianSkuController::class, 'create'])->name('admin.variants.create');
    Route::post('/variants', [VarianSkuController::class, 'store'])->name('admin.variants.store');
    Route::put('/variants/{id}', [VarianSkuController::class, 'update'])->name('admin.variants.update');
    Route::patch('/variants/{id}', [VarianSkuController::class, 'update'])->name('admin.variants.patch');
    Route::delete('/variants/{id}', [VarianSkuController::class, 'destroy'])->name('admin.variants.destroy');

    // Manajemen Pesanan & Status Pengiriman
    Route::get('/orders', [AdminPesananController::class, 'index'])->name('admin.orders.index');
    Route::get('/orders/{id}', [AdminPesananController::class, 'show'])->name('admin.orders.show');
    Route::patch('/orders/{id}/status', [AdminPesananController::class, 'updateStatus'])->name('admin.orders.update-status');
    Route::post('/orders/{id}/status', [AdminPesananController::class, 'updateStatus']);

    // Manajemen Retur Barang & Pengembalian Dana
    Route::get('/returns', [AdminReturController::class, 'index'])->name('admin.returns.index');
    Route::get('/returns/{id}', [AdminReturController::class, 'show'])->name('admin.returns.show');
    Route::patch('/returns/{id}/status', [AdminReturController::class, 'updateStatus'])->name('admin.returns.update-status');

    // Manajemen Data Pelanggan
    Route::get('/customers', [AdminPelangganController::class, 'index'])->name('admin.customers.index');
    Route::post('/customers', [AdminPelangganController::class, 'store'])->name('admin.customers.store');
    Route::get('/customers/{id}', [AdminPelangganController::class, 'show'])->name('admin.customers.show');
    Route::put('/customers/{id}', [AdminPelangganController::class, 'update'])->name('admin.customers.update');
    Route::patch('/customers/{id}', [AdminPelangganController::class, 'update'])->name('admin.customers.patch');
    Route::patch('/customers/{id}/toggle-status', [AdminPelangganController::class, 'toggleStatus'])->name('admin.customers.toggle-status');
    Route::patch('/customers/{id}/points', [AdminPelangganController::class, 'updatePoints'])->name('admin.customers.points');
    Route::patch('/customers/{id}/verify-email', [AdminPelangganController::class, 'verifyEmail'])->name('admin.customers.verify-email');
    Route::delete('/customers/{id}', [AdminPelangganController::class, 'destroy'])->name('admin.customers.destroy');

    // Manajemen Kategori Style & Kurasi Rekomendasi
    Route::get('/categories', [AdminKategoriController::class, 'index'])->name('admin.categories.index');
    Route::post('/categories', [AdminKategoriController::class, 'store'])->name('admin.categories.store');
    Route::put('/categories/{id}', [AdminKategoriController::class, 'update'])->name('admin.categories.update');
    Route::patch('/categories/{id}/toggle-recommendation', [AdminKategoriController::class, 'toggleRecommendation'])->name('admin.categories.toggle-recommendation');
    Route::post('/categories/{id}/assign-products', [AdminKategoriController::class, 'assignProducts'])->name('admin.categories.assign-products');
    Route::delete('/categories/{id}', [AdminKategoriController::class, 'destroy'])->name('admin.categories.destroy');
});

<<<<<<< HEAD
// Profile & Order/Location Management
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');

    // Cart & Checkout Routes (Wajib Login)
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/process', [CheckoutController::class, 'store'])->name('checkout.process');
    Route::get('/checkout/status/{id}', [CheckoutController::class, 'checkStatus'])->name('checkout.status');
    Route::get('/checkout/success/{id?}', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart/update', [CartController::class, 'updateCart'])->name('cart.update');
    Route::post('/cart/remove', [CartController::class, 'removeFromCart'])->name('cart.remove');
});

// Keranjang belanja - redirect ke login jika belum login
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

// RajaOngkir Web Routes
=======
/*
|--------------------------------------------------------------------------
| RajaOngkir Web Shipping Cost Endpoints
|--------------------------------------------------------------------------
*/
>>>>>>> 71a9c440aa3728717a19a681ca6e72de89f2171e
Route::prefix('rajaongkir')->group(function () {
    Route::get('/provinces', [RajaOngkirController::class, 'getProvinces'])->name('rajaongkir.provinces');
    Route::get('/cities/{provinceId}', [RajaOngkirController::class, 'getCities'])->name('rajaongkir.cities');
    Route::post('/check-cost', [RajaOngkirController::class, 'checkCost'])->name('rajaongkir.cost');
});
