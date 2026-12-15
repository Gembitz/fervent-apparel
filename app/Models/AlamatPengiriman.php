<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlamatPengiriman extends Model
{
    use HasFactory;

    protected $table = 'alamat_pengiriman';
    protected $primaryKey = 'id_alamat';

    protected $fillable = [
        'user_id',
        'label',
        'nama_penerima',
        'nomor_telepon',
        'provinsi',
        'kota',
        'kecamatan',
        'kode_pos',
        'alamat_lengkap',
        'catatan_patokan',
        'koordinat_gps',
        'is_utama',
    ];

    protected function casts(): array
    {
        return [
            'is_utama' => 'boolean',
        ];
    }

    /**
     * Relasi ke Pemilik Alamat (User / Pelanggan)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Scope untuk mengambil alamat utama user
     */
    public function scopeUtama($query)
    {
        return $query->where('is_utama', true);
    }
}

