<?php

use App\Http\Controllers\AlamatPengirimanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\RajaOngkirController;
use App\Http\Controllers\VarianSkuController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/collections/{category?}', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

// Men's Collection — tampilan saja, belum terhubung database
Route::get('/men', function () {
    return view('layout.age.men');
})->name('men.index');

// Collections Page — tampilan saja, belum terhubung database
Route::get('/collections-page', function () {
    return view('layout.age.collections');
})->name('collections.index');

// Autentikasi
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

// Verifikasi Email
Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail'])
    ->middleware(['signed', 'throttle:6,1'])
    ->name('verification.verify');

Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [AuthController::class, 'showVerificationNotice'])->name('verification.notice');
    Route::post('/email/verification-notification', [AuthController::class, 'resendVerificationEmail'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Buku Alamat Pengiriman Pelanggan (Backend CRUD)
    Route::prefix('alamat-pengiriman')->name('alamat.')->group(function () {
        Route::get('/', [AlamatPengirimanController::class, 'index'])->name('index');
        Route::post('/', [AlamatPengirimanController::class, 'store'])->name('store');
        Route::get('/{id}', [AlamatPengirimanController::class, 'show'])->name('show');
        Route::put('/{id}', [AlamatPengirimanController::class, 'update'])->name('update');
        Route::patch('/{id}', [AlamatPengirimanController::class, 'update'])->name('patch');
        Route::delete('/{id}', [AlamatPengirimanController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/set-utama', [AlamatPengirimanController::class, 'setUtama'])->name('set-utama');
    });
});

// ─── Owner & Admin: Laporan Keuangan & Statistik Penjualan (Frontend Views) ───
Route::get('/admin/reports', [LaporanController::class, 'index'])->name('admin.reports.index');
Route::get('/admin/reports/export/excel', [LaporanController::class, 'exportExcel'])->name('admin.reports.export.excel');
Route::get('/admin/reports/export/pdf', [LaporanController::class, 'exportPdf'])->name('admin.reports.export.pdf');
Route::get('/owner/reports', [LaporanController::class, 'index'])->name('owner.reports.index');

// ─── Admin Dashboard & Manajemen Produk ───
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.products.index');
    });

    Route::resource('products', ProdukController::class)->names([
        'index'   => 'admin.products.index',
        'create'  => 'admin.products.create',
        'store'   => 'admin.products.store',
        'show'    => 'admin.products.show',
        'edit'    => 'admin.products.edit',
        'update'  => 'admin.products.update',
        'destroy' => 'admin.products.destroy',
    ]);

    // Alias API admin.produk untuk kompatibilitas
    Route::apiResource('produk', ProdukController::class)->names('admin.produk');

    // Pengelolaan Stok & Varian (Frontend Views)
    Route::get('/variants', [VarianSkuController::class, 'index'])->name('admin.variants.index');
    Route::get('/variants/create', [VarianSkuController::class, 'create'])->name('admin.variants.create');

    // Endpoint Backend Varian SKU
    Route::post('/variants', [VarianSkuController::class, 'store'])->name('admin.variants.store');
    Route::put('/variants/{id}', [VarianSkuController::class, 'update'])->name('admin.variants.update');
    Route::patch('/variants/{id}', [VarianSkuController::class, 'update'])->name('admin.variants.patch');
    Route::delete('/variants/{id}', [VarianSkuController::class, 'destroy'])->name('admin.variants.destroy');
});

// Profile & Order/Location Management
Route::middleware('auth')->group(function () {
    Route::get('/profile', function () {
        $user = Auth::user();
        $userAddresses = \App\Models\AlamatPengiriman::where('user_id', $user->id)
            ->orderByDesc('is_utama')
            ->orderBy('id_alamat', 'asc')
            ->get();

        // Inisialisasi 1 alamat utama jika user belum punya alamat sama sekali
        if ($userAddresses->isEmpty()) {
            $default = \App\Models\AlamatPengiriman::create([
                'user_id' => $user->id,
                'label' => 'Rumah Utama',
                'nama_penerima' => $user->name,
                'nomor_telepon' => $user->nomor_telepon ?? '0812-3456-7890',
                'provinsi' => 'Jawa Tengah',
                'kota' => 'Semarang',
                'kecamatan' => 'Semarang Tengah',
                'kode_pos' => '50135',
                'alamat_lengkap' => 'Jl. Pandanaran No. 58, RT 02 / RW 04',
                'catatan_patokan' => 'Pagar putih dekat minimarket',
                'koordinat_gps' => '-6.9904, 110.4229',
                'is_utama' => true,
            ]);
            $userAddresses = collect([$default]);
        }

        return view('auth.profile', compact('userAddresses'));
    })->name('profile');

    // Web CRUD Buku Alamat Pengiriman Pelanggan
    Route::post('/alamat-pengiriman', [\App\Http\Controllers\AlamatPengirimanController::class, 'store'])->name('alamat.store');
    Route::put('/alamat-pengiriman/{id}', [\App\Http\Controllers\AlamatPengirimanController::class, 'update'])->name('alamat.update');
    Route::delete('/alamat-pengiriman/{id}', [\App\Http\Controllers\AlamatPengirimanController::class, 'destroy'])->name('alamat.destroy');
    Route::post('/alamat-pengiriman/{id}/utama', [\App\Http\Controllers\AlamatPengirimanController::class, 'setUtama'])->name('alamat.utama');

    // Cart & Checkout Routes (Wajib Login)
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart/update', [CartController::class, 'updateCart'])->name('cart.update');
    Route::post('/cart/remove', [CartController::class, 'removeFromCart'])->name('cart.remove');
});

// Keranjang belanja - redirect ke login jika belum login
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

// RajaOngkir Web Routes
Route::prefix('rajaongkir')->group(function () {
    Route::get('/provinces', [RajaOngkirController::class, 'getProvinces'])->name('rajaongkir.provinces');
    Route::get('/cities/{provinceId}', [RajaOngkirController::class, 'getCities'])->name('rajaongkir.cities');
    Route::post('/check-cost', [RajaOngkirController::class, 'checkCost'])->name('rajaongkir.cost');
});
