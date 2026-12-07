<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UlasanProduk extends Model
{
    use HasFactory;

    protected $table = 'ulasan_produk';
    protected $primaryKey = 'id_ulasan';

    protected $fillable = [
        'user_id',
        'produk_id',
        'pesanan_id',
        'rating',
        'komentar',
    ];

    protected function casts(): array
    {
        return [
            'user_id'    => 'integer',
            'produk_id'  => 'integer',
            'pesanan_id' => 'integer',
            'rating'     => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id', 'id_produk');
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id', 'id_pesanan');
    }
}
