<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Atribut yang dapat diisi secara massal (Mass Assignable).
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'avatar',
        'role',
        'poin_reward',
        'is_active',
    ];

    /**
     * Atribut yang disembunyikan saat serialisasi (misal: penarikan API).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting tipe data otomatis.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'poin_reward' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Helper check apakah pengguna adalah Admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Relasi ke Keranjang Belanja (1 User bisa memiliki banyak item di keranjang)
     */
    public function keranjang(): HasMany
    {
        return $this->hasMany(Keranjang::class, 'user_id');
    }

    /**
     * Relasi ke Pesanan (1 User bisa punya banyak Pesanan)
     */
    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'user_id');
    }

    /**
     * Relasi ke Alamat Pengiriman (1 Pelanggan bisa memiliki banyak alamat)
     */
    public function alamatPengiriman(): HasMany
    {
        return $this->hasMany(AlamatPengiriman::class, 'user_id', 'id');
    }

    /**
     * Alamat Pengiriman Utama (Default)
     */
    public function alamatUtama()
    {
        return $this->hasOne(AlamatPengiriman::class, 'user_id', 'id')->where('is_utama', true);
    }

    /**
     * Riwayat Mutasi Poin Reward (Ledger)
     */
    public function pointTransactions(): HasMany
    {
        return $this->hasMany(PointTransaction::class, 'user_id', 'id')->latest();
    }

    /**
     * Pengajuan Retur Barang & Pengembalian Dana milik Pelanggan
     */
    public function returPesanans(): HasMany
    {
        return $this->hasMany(ReturPesanan::class, 'user_id', 'id')->latest('id_retur');
    }

    /**
     * Ulasan Produk yang Ditulis Pelanggan
     */
    public function ulasanProduks(): HasMany
    {
        return $this->hasMany(UlasanProduk::class, 'user_id', 'id')->latest('id_ulasan');
    }

    /**
     * Produk Favorit (Wishlist) Pelanggan
     */
    public function favorits(): HasMany
    {
        return $this->hasMany(Favorit::class, 'user_id', 'id')->latest('id_favorit');
    }
}
