<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Favorit extends Model
{
    use HasFactory;

    protected $table = 'favorits';
    protected $primaryKey = 'id_favorit';

    protected $fillable = [
        'user_id',
        'produk_id',
    ];

    protected function casts(): array
    {
        return [
            'user_id'   => 'integer',
            'produk_id' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id', 'id_produk');
    }
}
