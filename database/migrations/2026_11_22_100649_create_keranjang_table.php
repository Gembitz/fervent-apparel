<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('keranjang', function (Blueprint $table) {
            $table->id('id_keranjang');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('produk_id')->constrained('produk', 'id_produk')->onDelete('cascade');
            $table->foreignId('varian_sku_id')->nullable()->constrained('varian_skus', 'id_varian')->nullOnDelete();
            $table->integer('kuantitas')->default(1);
            $table->timestamps();

            // Mencegah duplikasi baris: 1 user hanya memiliki 1 record untuk kombinasi produk + varian yang sama
            $table->unique(['user_id', 'produk_id', 'varian_sku_id'], 'user_produk_varian_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keranjang');
    }
};
