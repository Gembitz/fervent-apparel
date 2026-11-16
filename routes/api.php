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
