<?php

namespace App\Models;

<<<<<<< HEAD
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPesanan extends Model
{
    use HasFactory;

    protected $table = 'detail_pesanan';
    protected $primaryKey = 'id_detail_pesanan';

    protected $fillable = [
        'pesanan_id',
        'varian_sku_id',
        'kuantitas',
        'subtotal_harga',
    ];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id', 'id_pesanan');
    }

    public function varianSku(): BelongsTo
    {
        return $this->belongsTo(VarianSku::class, 'varian_sku_id', 'id_varian');
    }
}
=======
use Illuminate\Database\Eloquent\Model;

class DetailPesanan extends Model
{
    //
}
>>>>>>> 04fea4413a363220b9a4b1339c3d3e3be8166490
