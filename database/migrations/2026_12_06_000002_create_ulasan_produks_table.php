<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel ulasan_produk dengan constraint unik (1 user = 1 ulasan per produk).
     */
    public function up(): void
    {
        Schema::create('ulasan_produk', function (Blueprint $table) {
            $table->id('id_ulasan');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('produk_id')->constrained('produk', 'id_produk')->cascadeOnDelete();
            $table->unsignedBigInteger('pesanan_id')->nullable();
            $table->unsignedTinyInteger('rating'); // Nilai valid: 1 - 5
            $table->string('komentar', 500)->nullable(); // Opsional, maks 500 karakter
            $table->timestamps();

            // Menjamin di level database bahwa 1 pengguna hanya dapat memberi 1 ulasan per produk
            $table->unique(['user_id', 'produk_id'], 'ulasan_user_produk_unique');
            $table->index(['produk_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ulasan_produk');
    }
};
