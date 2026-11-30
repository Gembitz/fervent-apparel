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
use App\Http\Controllers\SaleController;
use App\Http\Controllers\VarianSkuController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sale', [SaleController::class, 'index'])->name('sale.index');

// Decart AI virtual try-on: token klien berumur pendek (API key tetap di server)
Route::get('/tryon/decart/status', [\App\Http\Controllers\DecartTryOnController::class, 'status'])->name('tryon.decart.status');
Route::post('/tryon/decart/token', [\App\Http\Controllers\DecartTryOnController::class, 'token'])
    ->middleware('throttle:20,1')
    ->name('tryon.decart.token');
Route::get('/new-release', [ProductController::class, 'index'])->defaults('category', 'new-release')->name('new-release.index');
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

    // Endpoint Backend Khusus Pengaturan Diskon Produk
    Route::patch('/products/{id}/discount', [ProdukController::class, 'updateDiscount'])->name('admin.products.discount');
    Route::post('/products/{id}/discount', [ProdukController::class, 'updateDiscount']);

    // Pengelolaan Stok & Varian (Frontend Views)
    Route::get('/variants', [VarianSkuController::class, 'index'])->name('admin.variants.index');
    Route::get('/variants/create', [VarianSkuController::class, 'create'])->name('admin.variants.create');

    // Endpoint Backend Varian SKU
    Route::post('/variants', [VarianSkuController::class, 'store'])->name('admin.variants.store');
    Route::put('/variants/{id}', [VarianSkuController::class, 'update'])->name('admin.variants.update');
    Route::patch('/variants/{id}', [VarianSkuController::class, 'update'])->name('admin.variants.patch');
    Route::delete('/variants/{id}', [VarianSkuController::class, 'destroy'])->name('admin.variants.destroy');

    // ─── Manajemen Pesanan & Status Pengiriman (Warehouse / Admin) ───
    Route::get('/orders', [\App\Http\Controllers\AdminPesananController::class, 'index'])->name('admin.orders.index');
    Route::get('/orders/{id}', [\App\Http\Controllers\AdminPesananController::class, 'show'])->name('admin.orders.show');
    Route::patch('/orders/{id}/status', [\App\Http\Controllers\AdminPesananController::class, 'updateStatus'])->name('admin.orders.update-status');
    Route::post('/orders/{id}/status', [\App\Http\Controllers\AdminPesananController::class, 'updateStatus']);

    // ─── Manajemen Data Pelanggan (Admin) ───
    Route::get('/customers', [\App\Http\Controllers\AdminPelangganController::class, 'index'])->name('admin.customers.index');
    Route::post('/customers', [\App\Http\Controllers\AdminPelangganController::class, 'store'])->name('admin.customers.store');
    Route::get('/customers/{id}', [\App\Http\Controllers\AdminPelangganController::class, 'show'])->name('admin.customers.show');
    Route::put('/customers/{id}', [\App\Http\Controllers\AdminPelangganController::class, 'update'])->name('admin.customers.update');
    Route::patch('/customers/{id}', [\App\Http\Controllers\AdminPelangganController::class, 'update'])->name('admin.customers.patch');
    Route::patch('/customers/{id}/toggle-status', [\App\Http\Controllers\AdminPelangganController::class, 'toggleStatus'])->name('admin.customers.toggle-status');
    Route::patch('/customers/{id}/points', [\App\Http\Controllers\AdminPelangganController::class, 'updatePoints'])->name('admin.customers.points');
    Route::patch('/customers/{id}/verify-email', [\App\Http\Controllers\AdminPelangganController::class, 'verifyEmail'])->name('admin.customers.verify-email');
    Route::delete('/customers/{id}', [\App\Http\Controllers\AdminPelangganController::class, 'destroy'])->name('admin.customers.destroy');

    // ─── Manajemen Kategori Style & Kurasi Rekomendasi (Admin) ───
    Route::get('/categories', [\App\Http\Controllers\AdminKategoriController::class, 'index'])->name('admin.categories.index');
    Route::post('/categories', [\App\Http\Controllers\AdminKategoriController::class, 'store'])->name('admin.categories.store');
    Route::put('/categories/{id}', [\App\Http\Controllers\AdminKategoriController::class, 'update'])->name('admin.categories.update');
    Route::patch('/categories/{id}/toggle-recommendation', [\App\Http\Controllers\AdminKategoriController::class, 'toggleRecommendation'])->name('admin.categories.toggle-recommendation');
    Route::post('/categories/{id}/assign-products', [\App\Http\Controllers\AdminKategoriController::class, 'assignProducts'])->name('admin.categories.assign-products');
    Route::delete('/categories/{id}', [\App\Http\Controllers\AdminKategoriController::class, 'destroy'])->name('admin.categories.destroy');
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

        // Ambil riwayat pesanan riil milik user yang sedang login beserta seluruh relasinya
        $ordersRaw = \App\Models\Pesanan::with([
            'detailPesanan.varianSku.produk',
            'pembayaran',
            'pengiriman',
            'alamatPengiriman'
        ])
        ->where('user_id', $user->id)
        ->latest('id_pesanan')
        ->get();

        $formattedOrders = $ordersRaw->map(function ($order) {
            $statusPesanan = strtolower($order->status_pesanan ?? 'pending');
            $statusBayar = strtolower($order->pembayaran?->status_bayar ?? 'unpaid');

            // Pemetaan Kategori Tab Shopee: unpaid, packed, shipping, delivered, return, cancelled
            $category = 'packed'; // default
            $statusLabel = 'Dikemas (Sedang Disiapkan)';

            if (in_array($statusPesanan, ['dibatalkan', 'cancelled', 'kadaluarsa', 'expire'])) {
                $category = 'cancelled';
                $statusLabel = 'Dibatalkan';
            } elseif (in_array($statusPesanan, ['pengembalian', 'return', 'refund'])) {
                $category = 'return';
                $statusLabel = 'Pengembalian Barang / Dana';
            } elseif ($statusPesanan === 'selesai' || in_array($statusBayar, ['selesai', 'completed'])) {
                $category = 'delivered';
                $statusLabel = 'Pesanan Selesai';
            } elseif ($statusPesanan === 'dikirim' || in_array($order->pengiriman?->status_pengiriman, ['shipping', 'dikirim', 'on_delivery'])) {
                $category = 'shipping';
                $statusLabel = 'Sedang Dikirim';
            } elseif ($statusPesanan === 'diproses' || in_array($statusBayar, ['paid', 'settlement'])) {
                $category = 'packed';
                $statusLabel = 'Dikemas (Siap Dikirim)';
            } else {
                $category = 'unpaid';
                $statusLabel = 'Belum Bayar (Menunggu Pembayaran)';
            }

            $items = $order->detailPesanan->map(function ($detail) {
                $prod = $detail->varianSku?->produk;
                $var = $detail->varianSku;
                return [
                    'name'           => $prod?->nama_produk ?? 'Pakaian Fervent',
                    'category'       => $prod?->kategori ?? 'Koleksi Fervent',
                    'color'          => $var?->warna ?? '#1B2A4A',
                    'size'           => $var?->ukuran ?? 'All Size',
                    'qty'            => (int) $detail->kuantitas,
                    'price'          => (float) ($prod?->harga_dasar ?? 0),
                    'priceFormatted' => 'Rp' . number_format($detail->subtotal_harga ?: (($prod?->harga_dasar ?? 0) * $detail->kuantitas), 0, ',', '.'),
                    'image'          => $prod?->gambar ?: 'https://images.unsplash.com/photo-1584273143981-41c073dfe8f8?auto=format&fit=crop&w=300&q=80',
                ];
            })->values()->all();

            $metode = strtoupper(str_replace('_', ' ', $order->pembayaran?->metode_bayar ?? $order->metode_pembayaran_dipilih ?? 'QRIS'));

            return [
                'id'               => $order->id_pesanan,
                'kode_pesanan'     => $order->kode_pesanan,
                'date'             => $order->created_at ? $order->created_at->translatedFormat('d M Y, H:i') . ' WIB' : date('d M Y, H:i') . ' WIB',
                'status'           => $category,
                'statusPesanan'    => $statusPesanan,
                'statusBayar'      => $statusBayar,
                'statusLabel'      => $statusLabel,
                'courier'          => $order->pengiriman?->nama_kurir ?: 'JNE Express',
                'trackingNumber'   => $order->pengiriman?->nomor_resi ?: ('FRV' . date('Ymd', strtotime($order->created_at)) . $order->id_pesanan),
                'estimatedArrival' => 'Estimasi 2-3 hari kerja',
                'total'            => (float) $order->total_tagihan,
                'totalFormatted'   => 'Rp' . number_format($order->total_tagihan, 0, ',', '.'),
                'paymentMethod'    => $metode,
                'vaNumber'         => $order->pembayaran?->va_number ?: ($order->pembayaran?->bill_key ?? null),
                'qrCodeUrl'        => $order->pembayaran?->qr_code_url ?? null,
                'paymentUrl'       => route('checkout.success', ['id' => $order->id_pesanan]),
                'items'            => $items,
            ];
        })->values()->all();

        return view('auth.profile', compact('userAddresses', 'formattedOrders'));
    })->name('profile');

    // Web CRUD Buku Alamat Pengiriman Pelanggan
    Route::post('/alamat-pengiriman', [\App\Http\Controllers\AlamatPengirimanController::class, 'store'])->name('alamat.store');
    Route::put('/alamat-pengiriman/{id}', [\App\Http\Controllers\AlamatPengirimanController::class, 'update'])->name('alamat.update');
    Route::delete('/alamat-pengiriman/{id}', [\App\Http\Controllers\AlamatPengirimanController::class, 'destroy'])->name('alamat.destroy');
    Route::post('/alamat-pengiriman/{id}/utama', [\App\Http\Controllers\AlamatPengirimanController::class, 'setUtama'])->name('alamat.utama');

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
Route::prefix('rajaongkir')->group(function () {
    Route::get('/provinces', [RajaOngkirController::class, 'getProvinces'])->name('rajaongkir.provinces');
    Route::get('/cities/{provinceId}', [RajaOngkirController::class, 'getCities'])->name('rajaongkir.cities');
    Route::post('/check-cost', [RajaOngkirController::class, 'checkCost'])->name('rajaongkir.cost');
});
