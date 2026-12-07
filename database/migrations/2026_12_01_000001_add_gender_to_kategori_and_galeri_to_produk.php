<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kategori', function (Blueprint $table) {
            if (! Schema::hasColumn('kategori', 'gender')) {
                $table->string('gender', 20)->default('women')->after('slug');
            }
        });

        Schema::table('produk', function (Blueprint $table) {
            if (! Schema::hasColumn('produk', 'galeri_gambar')) {
                $table->json('galeri_gambar')->nullable()->after('gambar');
            }
        });
    }

    public function down(): void
    {
        Schema::table('kategori', function (Blueprint $table) {
            if (Schema::hasColumn('kategori', 'gender')) {
                $table->dropColumn('gender');
            }
        });

        Schema::table('produk', function (Blueprint $table) {
            if (Schema::hasColumn('produk', 'galeri_gambar')) {
                $table->dropColumn('galeri_gambar');
            }
        });
    }
};
