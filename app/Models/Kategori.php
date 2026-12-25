<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategori';
    protected $primaryKey = 'id_kategori';

    protected $fillable = [
        'nama_kategori',
        'slug',
        'gender',
        'trend_style',
        'bahan',
        'diskon',
        'voucher',
        'deskripsi',
        'is_recommended',
        'urutan_rekomendasi',
    ];

    public function getGenderLabelAttribute(): string
    {
        return match (strtolower((string) $this->gender)) {
            'men'    => 'Men (Pria)',
            'unisex' => 'Unisex',
            default  => 'Women (Wanita)',
        };
    }

    protected function casts(): array
    {
        return [
            'diskon'             => 'decimal:2',
            'is_recommended'     => 'boolean',
            'urutan_rekomendasi' => 'integer',
        ];
    }

    public function produks(): HasMany
    {
        return $this->hasMany(Produk::class, 'kategori_id', 'id_kategori');
    }
}
