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
        Schema::create('alamat_pengiriman', function (Blueprint $table) {
            $table->id('id_alamat');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('label', 50)->default('Rumah'); // Rumah, Kantor, Kost, Apartemen, dll.
            $table->string('nama_penerima', 100);
            $table->string('nomor_telepon', 30);
            $table->string('provinsi', 100)->nullable();
            $table->string('kota', 100)->nullable();
            $table->string('kecamatan', 100)->nullable();
            $table->string('kode_pos', 10)->nullable();
            $table->text('alamat_lengkap');
            $table->string('catatan_patokan')->nullable();
            $table->string('koordinat_gps')->nullable(); // contoh: "-6.2297, 106.8075"
            $table->boolean('is_utama')->default(false); // Penanda alamat default / utama
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alamat_pengiriman');
    }
};

