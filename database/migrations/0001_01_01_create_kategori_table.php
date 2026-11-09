<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori', function (Blueprint $table) {
            $table->id('id_kategori');
            $table->string('nama_kategori');
            $table->string('trend_style')->nullable(); // contoh: Casual, Streetwear, Formal
            $table->string('bahan')->nullable();         // contoh: Katun, Fleece, Denim
            $table->decimal('diskon', 5, 2)->default(0); // persentase diskon kategori
            $table->string('voucher')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori');
    }
};