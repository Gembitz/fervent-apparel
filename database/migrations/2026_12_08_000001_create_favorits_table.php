<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel favorits untuk menyimpan wishlist produk setiap pengguna.
     */
    public function up(): void
    {
        Schema::create('favorits', function (Blueprint $table) {
            $table->id('id_favorit');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('produk_id')->constrained('produk', 'id_produk')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'produk_id'], 'favorit_user_produk_unique');
            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favorits');
    }
};
