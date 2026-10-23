<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id('id_pesanan');
            $table->foreignId('pelanggan_id')->constrained('pelanggan', 'id_pelanggan')->onDelete('cascade');
            $table->dateTime('tanggal_pesan')->useCurrent();
            $table->string('status_pesanan')->default('pending'); // pending, diproses, dikirim, selesai, dibatalkan
            $table->decimal('total_tagihan', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};