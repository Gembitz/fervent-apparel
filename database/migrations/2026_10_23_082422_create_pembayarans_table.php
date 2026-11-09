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
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->foreignId('pesanan_id')->constrained('pesanan', 'id_pesanan')->onDelete('cascade');
            $table->dateTime('tgl_bayar')->nullable();
            $table->string('metode_bayar')->nullable();
            $table->decimal('jumlah_bayar', 12, 2);
            $table->string('status_bayar')->default('unpaid');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
