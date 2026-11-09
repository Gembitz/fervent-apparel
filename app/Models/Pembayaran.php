<?php

namespace App\Models;

<<<<<<< HEAD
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
        'tgl_bayar',
        'metode_bayar',
        'jumlah_bayar',
        'status_bayar',
    ];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id', 'id_pesanan');
    }
}
=======
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    //
}
>>>>>>> 04fea4413a363220b9a4b1339c3d3e3be8166490
