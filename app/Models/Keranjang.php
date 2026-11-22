<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Keranjang extends Model
{
    use HasFactory;

    protected $table = 'keranjang';
    protected $primaryKey = 'id_keranjang';

    protected $fillable = [
        'user_id',
        'produk_id',
        'varian_sku_id',
        'kuantitas',
    ];

    protected $casts = [
        'kuantitas' => 'integer',
    ];

    /**
     * Relasi ke User pemilik item keranjang.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke Master Produk.
     */
    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id', 'id_produk');
    }

    /**
     * Relasi ke Varian SKU (Ukuran, Warna, Stok Fisik).
     */
    public function varianSku(): BelongsTo
    {
        return $this->belongsTo(VarianSku::class, 'varian_sku_id', 'id_varian');
    }

    /**
     * Helper untuk menghitung subtotal harga item ini.
     */
    public function getSubtotalAttribute(): float
    {
        $harga = (float) ($this->produk?->harga_dasar ?? 0);
        return $harga * $this->kuantitas;
    }
}

