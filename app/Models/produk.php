<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';
    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'kategori_id',
        'nama_produk',
        'brand',
        'sku',
        'deskripsi',
        'harga_dasar',
        'harga_coret',
        'diskon',
        'rating',
        'badge',
        'status',
        'gambar',
    ];

    /**
     * Relasi ke Varian SKU (1 Produk memiliki banyak Varian Warna & Ukuran).
     */
    public function varianSkus(): HasMany
    {
        return $this->hasMany(VarianSku::class, 'produk_id', 'id_produk');
    }

    /**
     * Relasi ke Kategori Produk.
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id', 'id_kategori');
    }
}
