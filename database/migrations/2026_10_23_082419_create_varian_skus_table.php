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
        Schema::create('varian_skus', function (Blueprint $table) {
            $table->id('id_varian');
            $table->foreignId('produk_id')->constrained('produk', 'id_produk')->onDelete('cascade');
            $table->string('ukuran');
            $table->string('warna');
            $table->integer('stok_fisik')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('varian_skus');
    }
};
