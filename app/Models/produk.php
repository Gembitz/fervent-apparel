<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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
        'galeri_gambar',
        'video',
    ];

    protected function casts(): array
    {
        return [
            'harga_dasar'   => 'decimal:2',
            'harga_coret'   => 'decimal:2',
            'diskon'        => 'integer',
            'rating'        => 'float',
            'galeri_gambar' => 'array',
        ];
    }

    /**
     * Accessor URL Gambar
     */
    public function getGambarUrlAttribute(): ?string
    {
        if (! $this->gambar) {
            return null;
        }

        if (str_starts_with($this->gambar, 'http://') || str_starts_with($this->gambar, 'https://')) {
            return $this->gambar;
        }

        return Storage::url($this->gambar);
    }

    /**
     * Accessor URL Video Produk
     */
    public function getVideoUrlAttribute(): ?string
    {
        if (! $this->video) {
            return null;
        }

        if (str_starts_with($this->video, 'http://') || str_starts_with($this->video, 'https://')) {
            return \App\Support\VideoUrlResolver::resolve($this->video);
        }

        return Storage::url($this->video);
    }

    /**
     * Accessor Slug SEO
     */
    public function getSlugAttribute(): string
    {
        return Str::slug($this->nama_produk) . '-' . $this->id_produk;
    }

    /**
     * Accessor URL untuk setiap gambar galeri tambahan manual.
     */
    public function getGaleriGambarUrlsAttribute(): array
    {
        $items = is_array($this->galeri_gambar) ? $this->galeri_gambar : [];

        return collect($items)
            ->filter(fn ($path) => is_string($path) && trim($path) !== '')
            ->map(function (string $path) {
                $trimmed = trim($path);
                if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
                    return $trimmed;
                }

                return Storage::url($trimmed);
            })
            ->values()
            ->all();
    }

    /**
     * Accessor Multi-Angle Gallery Images (hanya menampilkan gambar utama + galeri manual produk ini).
     */
    public function getGalleryImagesAttribute(): array
    {
        $images = [];

        if ($this->gambar_url) {
            $images[] = $this->gambar_url;
        }

        foreach ($this->galeri_gambar_urls as $extraUrl) {
            if (! in_array($extraUrl, $images, true)) {
                $images[] = $extraUrl;
            }
        }

        if (empty($images)) {
            $images[] = 'https://images.unsplash.com/photo-1584273143981-41c073dfe8f8?auto=format&fit=crop&w=1200&q=85';
        }

        return $images;
    }

    /**
     * Hitung total stok fisik dari seluruh varian SKU
     */
    public function getTotalStokAttribute(): int
    {
        return (int) $this->varianSkus()->sum('stok_fisik');
    }

    /**
     * Daftar warna unik dari varian SKU
     */
    public function getDaftarWarnaAttribute(): array
    {
        return $this->varianSkus->pluck('warna')->filter()->unique()->values()->all();
    }

    /**
     * Daftar ukuran unik dari varian SKU
     */
    public function getDaftarUkuranAttribute(): array
    {
        return $this->varianSkus->pluck('ukuran')->filter()->unique()->values()->all();
    }

    /**
     * Relasi ke Kategori
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id', 'id_kategori');
    }

    /**
     * Relasi ke Varian SKU
     */
    public function varianSkus(): HasMany
    {
        return $this->hasMany(VarianSku::class, 'produk_id', 'id_produk');
    }

    /**
     * Relasi ke Ulasan Produk
     */
    public function ulasanProduks(): HasMany
    {
        return $this->hasMany(UlasanProduk::class, 'produk_id', 'id_produk')->latest('id_ulasan');
    }

    /**
     * Relasi ke Daftar Favorit Pengguna
     */
    public function favorits(): HasMany
    {
        return $this->hasMany(Favorit::class, 'produk_id', 'id_produk');
    }
}
