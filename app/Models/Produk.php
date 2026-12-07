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
    ];

    protected function casts(): array
    {
        return [
            'harga_dasar' => 'decimal:2',
            'harga_coret' => 'decimal:2',
            'diskon' => 'integer',
            'rating' => 'float',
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
     * Accessor Slug SEO
     */
    public function getSlugAttribute(): string
    {
        return Str::slug($this->nama_produk) . '-' . $this->id_produk;
    }

    /**
     * Accessor Multi-Angle Gallery Images
     */
    public function getGalleryImagesAttribute(): array
    {
        $main = $this->gambar_url ?: 'https://images.unsplash.com/photo-1584273143981-41c073dfe8f8?auto=format&fit=crop&w=1200&q=85';

        // Galeri foto multi-sudut untuk referensi produk tas mewah MCM
        if ($this->sku === 'MCM-STK-4239575' || Str::contains(strtolower($this->nama_produk), 'mcm')) {
            return [
                $main,
                'https://images.unsplash.com/photo-1546938576-6e6a64f317cc?auto=format&fit=crop&w=1200&q=85',
                'https://images.unsplash.com/photo-1622560480605-d83c853bc5c3?auto=format&fit=crop&w=1200&q=85',
                'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?auto=format&fit=crop&w=1200&q=85',
            ];
        }

        if (Str::contains(strtolower($this->nama_produk), 'blazer')) {
            return [
                $main,
                'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=1200&q=85',
                'https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=1200&q=85',
                'https://images.unsplash.com/photo-1550614000-4895a10e1bfd?auto=format&fit=crop&w=1200&q=85',
            ];
        }

        if (Str::contains(strtolower($this->nama_produk), 'dress') || Str::contains(strtolower($this->nama_produk), 'gown')) {
            return [
                $main,
                'https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=1200&q=85',
                'https://images.unsplash.com/photo-1502716119720-b23a93e5fe1b?auto=format&fit=crop&w=1200&q=85',
                'https://images.unsplash.com/photo-1566174053879-31528523f8ae?auto=format&fit=crop&w=1200&q=85',
            ];
        }

        if (Str::contains(strtolower($this->nama_produk), 'skirt') || Str::contains(strtolower($this->nama_produk), 'pants')) {
            return [
                $main,
                'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=1200&q=85',
                'https://images.unsplash.com/photo-1551803091-e20673f15770?auto=format&fit=crop&w=1200&q=85',
                'https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?auto=format&fit=crop&w=1200&q=85',
            ];
        }

        return [
            $main,
            'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=1200&q=85',
            'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?auto=format&fit=crop&w=1200&q=85',
            'https://images.unsplash.com/photo-1485968579580-b6d095142e6e?auto=format&fit=crop&w=1200&q=85',
        ];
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
     * Atur persentase diskon produk (0-100%) secara aman.
     * Otomatis menyimpan harga asli ke harga_coret dan menghitung harga_dasar setelah diskon.
     */
    public function setDiscountPercentage(int $persen): self
    {
        $persen = max(0, min(100, $persen));

        $hargaAsli = ($this->harga_coret && (float) $this->harga_coret > 0)
            ? (float) $this->harga_coret
            : (float) $this->harga_dasar;

        if ($persen > 0) {
            $this->harga_coret = $hargaAsli;
            $this->harga_dasar = round($hargaAsli * (100 - $persen) / 100, 2);
            $this->diskon = $persen;
        } else {
            $this->harga_dasar = $hargaAsli;
            $this->harga_coret = null;
            $this->diskon = 0;
        }

        return $this;
    }

    /**
     * Accessor nominal potongan diskon dalam Rupiah.
     */
    public function getNominalDiskonAttribute(): float
    {
        if ($this->harga_coret && (float) $this->harga_coret > (float) $this->harga_dasar) {
            return round((float) $this->harga_coret - (float) $this->harga_dasar, 2);
        }

        return 0.0;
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
}
