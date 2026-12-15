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
        Schema::table('kategori', function (Blueprint $table) {
            if (! Schema::hasColumn('kategori', 'slug')) {
                $table->string('slug')->nullable()->unique()->after('nama_kategori');
            }
            if (! Schema::hasColumn('kategori', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('voucher');
            }
            if (! Schema::hasColumn('kategori', 'is_recommended')) {
                $table->boolean('is_recommended')->default(false)->after('deskripsi');
            }
            if (! Schema::hasColumn('kategori', 'urutan_rekomendasi')) {
                $table->integer('urutan_rekomendasi')->default(0)->after('is_recommended');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kategori', function (Blueprint $table) {
            foreach (['urutan_rekomendasi', 'is_recommended', 'deskripsi', 'slug'] as $col) {
                if (Schema::hasColumn('kategori', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};

