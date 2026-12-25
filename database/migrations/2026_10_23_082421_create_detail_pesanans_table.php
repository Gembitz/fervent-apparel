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
        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->id('id_detail_pesanan');
            $table->foreignId('pesanan_id')->constrained('pesanan', 'id_pesanan')->onDelete('cascade');
            $table->foreignId('varian_sku_id')->constrained('varian_skus', 'id_varian')->onDelete('cascade');
            $table->integer('kuantitas');
            $table->decimal('subtotal_harga', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan');
    }
};
