<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('varian_skus', function (Blueprint $table) {
            $table->id('id_varian');
            $table->foreignId('produk_id')->constrained('produk', 'id_produk')->onDelete('cascade');
            $table->string('ukuran'); // Contoh: S, M, L, XL
            $table->string('warna');  // Contoh: Hitam, Putih, Navy
            $table->integer('stok_fisik')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('varian_skus');
    }
};