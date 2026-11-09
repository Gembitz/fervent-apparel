<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengiriman extends Model
{
    use HasFactory;

    protected $table = 'pengiriman';
    protected $primaryKey = 'id_pengiriman';

    protected $fillable = [
        'id_pesanan',
        'nama_kurir',
        'ongkos_kirim',
        'nomor_resi',
        'status_pengiriman',
        'label_pdf_path',
    ];

    protected function casts(): array
    {
        return [
            'ongkos_kirim' => 'double',
        ];
    }

    /**
     * Relasi balik ke Pesanan (1 Pengiriman dimiliki oleh 1 Pesanan)
     */
    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }
}
