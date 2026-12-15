<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'pesanan_id',
        'transaction_id',
        'kode_pesanan',
        'tgl_bayar',
        'metode_bayar',
        'bank',
        'va_number',
        'bill_key',
        'biller_code',
        'qr_code_url',
        'qr_string',
        'jumlah_bayar',
        'status_bayar',
        'payload_notifikasi',
    ];

    protected $casts = [
        'payload_notifikasi' => 'array',
        'tgl_bayar' => 'datetime',
    ];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id', 'id_pesanan');
    }
}
