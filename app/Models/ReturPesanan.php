<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ReturPesanan extends Model
{
    use HasFactory;

    protected $table = 'retur_pesanan';
    protected $primaryKey = 'id_retur';

    public const STATUS_LABELS = [
        'menunggu_konfirmasi' => 'Menunggu Konfirmasi Admin',
        'disetujui'           => 'Disetujui (Kirim Barang Retur)',
        'barang_dikirim'      => 'Barang Retur Dikirim Pembeli',
        'refund_selesai'      => 'Dana / Poin Sudah Dikembalikan',
        'ditolak'             => 'Pengajuan Ditolak',
    ];

    public const REFUND_METHOD_LABELS = [
        'bank'    => 'Transfer Bank',
        'ewallet' => 'Saldo E-Wallet',
        'poin'    => 'Poin Belanja FERVENT',
    ];

    protected $fillable = [
        'pesanan_id',
        'user_id',
        'kode_retur',
        'status_pesanan_sebelumnya',
        'alasan',
        'deskripsi',
        'bukti_foto',
        'items_retur',
        'metode_refund',
        'tujuan_penyedia',
        'tujuan_nomor',
        'tujuan_nama',
        'nominal_refund',
        'poin_refund',
        'status_retur',
        'resi_retur',
        'kurir_retur',
        'referensi_refund',
        'catatan_admin',
        'stok_dikembalikan',
        'disetujui_at',
        'dana_dikembalikan_at',
    ];

    protected function casts(): array
    {
        return [
            'items_retur'          => 'array',
            'nominal_refund'       => 'decimal:2',
            'poin_refund'          => 'integer',
            'stok_dikembalikan'    => 'boolean',
            'disetujui_at'         => 'datetime',
            'dana_dikembalikan_at' => 'datetime',
        ];
    }

    public function getBuktiFotoUrlAttribute(): ?string
    {
        if (! $this->bukti_foto) {
            return null;
        }

        if (str_starts_with($this->bukti_foto, 'http://') || str_starts_with($this->bukti_foto, 'https://')) {
            return $this->bukti_foto;
        }

        return Storage::url($this->bukti_foto);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status_retur] ?? ucfirst(str_replace('_', ' ', (string) $this->status_retur));
    }

    public function getMetodeRefundLabelAttribute(): string
    {
        return self::REFUND_METHOD_LABELS[$this->metode_refund] ?? strtoupper((string) $this->metode_refund);
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id', 'id_pesanan');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
