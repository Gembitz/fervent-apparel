<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VarianSku extends Model
{
    use HasFactory;

    protected $table = 'varian_skus';
    protected $primaryKey = 'id_varian';

    protected $fillable = [
        'produk_id',
        'ukuran',
        'warna',
        'stok_fisik',
    ];

    protected function casts(): array
    {
        return [
            'stok_fisik' => 'integer',
        ];
    }

    /**
     * Relasi ke Produk
     */
    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id', 'id_produk');
    }

    /**
     * Relasi ke Detail Pesanan
     */
    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'varian_sku_id', 'id_varian');
    }
}
>>>>>>> 04fea4413a363220b9a4b1339c3d3e3be8166490
