<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom video pada tabel produk untuk mendukung upload video produk.
     */
    public function up(): void
    {
        if (Schema::hasTable('produk') && ! Schema::hasColumn('produk', 'video')) {
            Schema::table('produk', function (Blueprint $table) {
                $table->string('video')->nullable()->after('gambar');
            });
        }
    }

    /**
     * Kembalikan perubahan migrasi.
     */
    public function down(): void
    {
        if (Schema::hasTable('produk') && Schema::hasColumn('produk', 'video')) {
            Schema::table('produk', function (Blueprint $table) {
                $table->dropColumn('video');
            });
        }
    }
};
