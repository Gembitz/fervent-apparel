<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';

    protected $fillable = [
        'user_id',
        'alamat_pengiriman_id',
        'kode_pesanan',
        'tanggal_pesan',
        'status_pesanan',
        'total_tagihan',
        'poin_diperoleh',
        'poin_diberikan_at',
        'poin_digunakan',
        'potongan_poin',
        'snap_token',
        'metode_pembayaran_dipilih',
        'catatan_pesanan',
    ];

    protected $casts = [
        'poin_diperoleh'    => 'integer',
        'poin_diberikan_at' => 'datetime',
        'poin_digunakan'    => 'integer',
        'potongan_poin'     => 'decimal:2',
    ];

    public function alamatPengiriman(): BelongsTo
    {
        return $this->belongsTo(AlamatPengiriman::class, 'alamat_pengiriman_id', 'id_alamat');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'pesanan_id', 'id_pesanan');
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'pesanan_id', 'id_pesanan');
    }

    public function pengiriman(): HasOne
    {
        return $this->hasOne(Pengiriman::class, 'id_pesanan', 'id_pesanan');
    }

    public function returPesanans(): HasMany
    {
        return $this->hasMany(ReturPesanan::class, 'pesanan_id', 'id_pesanan')->latest('id_retur');
    }

    public function returAktif(): HasOne
    {
        return $this->hasOne(ReturPesanan::class, 'pesanan_id', 'id_pesanan')->latestOfMany('id_retur');
    }
}
