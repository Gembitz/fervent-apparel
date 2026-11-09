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
        Schema::create('laporan', function (Blueprint $table) {
            $table->id('id_laporan');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Admin yang me-generate[cite: 12]
            $table->string('periode'); // Contoh: '2026-10' atau '2026-Q4'[cite: 12]
            $table->decimal('total_pendapatan', 15, 2)->default(0);[cite: 12]
            $table->integer('total_pesanan_selesai')->default(0);
            $table->integer('total_produk_terjual')->default(0); // Total unit semua baju/aksesoris terjual
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
