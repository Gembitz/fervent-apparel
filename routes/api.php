<?php

use App\Http\Controllers\AlamatPengirimanController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::prefix('auth')->group(function () {
    // Publik (Tanpa token)
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Terproteksi (Wajib Bearer Token)
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

/*
|--------------------------------------------------------------------------
| Buku Alamat Pengiriman Pelanggan (API)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->prefix('alamat-pengiriman')->group(function () {
    Route::get('/', [AlamatPengirimanController::class, 'index']);
    Route::post('/', [AlamatPengirimanController::class, 'store']);
    Route::get('/{id}', [AlamatPengirimanController::class, 'show']);
    Route::put('/{id}', [AlamatPengirimanController::class, 'update']);
    Route::delete('/{id}', [AlamatPengirimanController::class, 'destroy']);
    Route::post('/{id}/set-utama', [AlamatPengirimanController::class, 'setUtama']);
});

/*
|--------------------------------------------------------------------------
| RajaOngkir Logistic Routes (API)
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\RajaOngkirController;
use App\Http\Controllers\WilayahController;

Route::prefix('rajaongkir')->group(function () {
    Route::get('/provinces', [RajaOngkirController::class, 'getProvinces']);
    Route::get('/cities/{provinceId}', [RajaOngkirController::class, 'getCities']);
    Route::post('/check-cost', [RajaOngkirController::class, 'checkCost']);
});

/*
|--------------------------------------------------------------------------
| Master Data Wilayah Indonesia (Cascading Dropdown API)
|--------------------------------------------------------------------------
*/
Route::prefix('wilayah')->group(function () {
    Route::get('/provinces', [WilayahController::class, 'provinces']);
    Route::get('/regencies', [WilayahController::class, 'regencies']);
    Route::get('/districts', [WilayahController::class, 'districts']);
    Route::get('/postal-code', [WilayahController::class, 'postalCode']);
});

/*
|--------------------------------------------------------------------------
| Payment Gateway & Webhook Callback (Midtrans)
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\MidtransWebhookController;

Route::post('/payment/webhook', [MidtransWebhookController::class, 'handle']);

