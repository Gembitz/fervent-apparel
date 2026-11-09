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
        Schema::create('produk', function (Blueprint $table) {
            $table->id('id_produk');
            $table->foreignId('kategori_id')->constrained('kategori', 'id_kategori')->onDelete('cascade');
            $table->string('nama_produk');
            $table->string('brand')->nullable()->default('FERVENT ATELIER');
            $table->string('sku')->nullable();
            $table->text('deskripsi')->nullable();
            $table->decimal('harga_dasar', 12, 2);
            $table->decimal('harga_coret', 12, 2)->nullable();
            $table->integer('diskon')->nullable()->default(0);
            $table->float('rating')->default(0);
            $table->string('badge')->nullable(); // TRENDING, NEW, SALE, FAST DELIVERY, LIMITED EDITION
            $table->string('status')->default('active'); // active, draft, archived
            $table->string('gambar')->nullable(); // Path gambar WebP
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
