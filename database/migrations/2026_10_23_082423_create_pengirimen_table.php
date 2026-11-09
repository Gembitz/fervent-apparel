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
        Schema::create('pengiriman', function (Blueprint $table) {
            $table->id('id_pengiriman');
            $table->foreignId('id_pesanan')->constrained('pesanan', 'id_pesanan')->onDelete('cascade');
            $table->string('nama_kurir'); // misal: JNE, J&T, Pos Indonesia
            $table->decimal('ongkos_kirim', 12, 2)->default(0);
            $table->string('nomor_resi')->nullable(); // diisi saat admin/API generate resi
            $table->string('status_pengiriman')->default('pending'); // pending, diproses, dikirim, terkirim
            $table->string('label_pdf_path')->nullable(); // jalur simpan file PDF resi pengiriman
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengiriman');
    }
};
