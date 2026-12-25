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
        Schema::create('retur_pesanan', function (Blueprint $table) {
            $table->id('id_retur');
            $table->foreignId('pesanan_id')->constrained('pesanan', 'id_pesanan')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('kode_retur', 40)->unique();
            $table->string('status_pesanan_sebelumnya', 30)->default('selesai');
            $table->string('alasan', 150);
            $table->text('deskripsi')->nullable();
            $table->string('bukti_foto', 500)->nullable();
            $table->json('items_retur')->nullable();

            // Pilihan Pengembalian Dana: bank, ewallet, poin
            $table->string('metode_refund', 30);
            $table->string('tujuan_penyedia', 60)->nullable(); // Nama Bank / Nama E-Wallet / 'FERVENT Poin Belanja'
            $table->string('tujuan_nomor', 60)->nullable();    // No. Rekening / No. HP E-Wallet
            $table->string('tujuan_nama', 120)->nullable();    // Atas Nama Pemilik Rekening / Akun

            $table->decimal('nominal_refund', 12, 2)->default(0);
            $table->integer('poin_refund')->default(0);

            // Status alur retur: menunggu_konfirmasi, disetujui, barang_dikirim, refund_selesai, ditolak
            $table->string('status_retur', 40)->default('menunggu_konfirmasi');
            $table->string('resi_retur', 100)->nullable();
            $table->string('kurir_retur', 60)->nullable();
            $table->string('referensi_refund', 120)->nullable();
            $table->text('catatan_admin')->nullable();

            $table->boolean('stok_dikembalikan')->default(false);
            $table->timestamp('disetujui_at')->nullable();
            $table->timestamp('dana_dikembalikan_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status_retur']);
            $table->index(['pesanan_id', 'status_retur']);
        });

        Schema::table('pesanan', function (Blueprint $table) {
            if (! Schema::hasColumn('pesanan', 'poin_digunakan')) {
                $table->integer('poin_digunakan')->default(0)->after('poin_diberikan_at');
            }
            if (! Schema::hasColumn('pesanan', 'potongan_poin')) {
                $table->decimal('potongan_poin', 12, 2)->default(0)->after('poin_digunakan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            if (Schema::hasColumn('pesanan', 'potongan_poin')) {
                $table->dropColumn('potongan_poin');
            }
            if (Schema::hasColumn('pesanan', 'poin_digunakan')) {
                $table->dropColumn('poin_digunakan');
            }
        });

        Schema::dropIfExists('retur_pesanan');
    }
};
