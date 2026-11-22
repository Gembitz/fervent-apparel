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

    protected $appends = [
        'harga_final',
        'nominal_diskon',
    ];

    /**
     * Hitung harga final setelah diskon.
     * Jika ada diskon (> 0), hitung dari harga_coret atau harga_dasar.
     */
    public function getHargaFinalAttribute(): float
    {
        $hargaDasar = (float) $this->harga_dasar;
        $diskon = (int) ($this->diskon ?? 0);

        if ($diskon > 0) {
            // Jika harga_coret ditentukan, harga_coret adalah harga awal, harga_dasar adalah harga setelah diskon
            // Namun jika diskon baru diterapkan dan harga_coret belum diisi, harga_coret otomatis menjadi harga_dasar asli
            return (float) round($hargaDasar * (1 - ($diskon / 100)), 2);
        }

        return $hargaDasar;
    }

    /**
     * Hitung nominal potongan diskon dalam Rupiah.
     */
    public function getNominalDiskonAttribute(): float
    {
        $diskon = (int) ($this->diskon ?? 0);
        if ($diskon > 0) {
            $hargaAwal = (float) ($this->harga_coret ?: $this->harga_dasar);
            return (float) round($hargaAwal * ($diskon / 100), 2);
        }

        return 0;
    }

    /**
     * Helper mutator/method untuk menyetel persentase diskon & otomatis menghitung harga coret.
     */
    public function setDiscountPercentage(int $persentase): void
    {
        if ($persentase < 0 || $persentase > 100) {
            throw new \InvalidArgumentException('Persentase diskon harus bernilai antara 0 hingga 100.');
        }

        if ($persentase === 0) {
            // Hapus diskon & kembalikan harga awal jika sebelumnya ada harga coret
            if ($this->harga_coret && $this->harga_coret > $this->harga_dasar) {
                $this->harga_dasar = $this->harga_coret;
            }
            $this->diskon = 0;
            $this->harga_coret = null;
            if ($this->badge === 'SALE') {
                $this->badge = null;
            }
        } else {
            // Jika harga_coret belum ada, harga_dasar saat ini dijadikan harga_coret (harga asli sebelum diskon)
            $hargaAsli = (float) ($this->harga_coret ?: $this->harga_dasar);
            $this->harga_coret = $hargaAsli;
            $this->diskon = $persentase;
            $this->harga_dasar = round($hargaAsli * (1 - ($persentase / 100)), 2);
        }
    }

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
