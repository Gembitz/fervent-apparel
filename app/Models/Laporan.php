<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporan';
    protected $primaryKey = 'id_laporan';

    protected $fillable = [
        'user_id',
        'periode',
        'total_pendapatan',
        'total_pesanan_selesai',
        'total_produk_terjual',
    ];

    protected function casts(): array
    {
        return [
            'total_pendapatan' => 'double',
            'total_pesanan_selesai' => 'integer',
            'total_produk_terjual' => 'integer',
        ];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
