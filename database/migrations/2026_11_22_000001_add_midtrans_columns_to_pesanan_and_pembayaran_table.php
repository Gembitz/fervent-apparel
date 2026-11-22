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
        Schema::table('pesanan', function (Blueprint $table) {
            $table->string('kode_pesanan', 64)->nullable()->unique()->after('id_pesanan');
            $table->string('snap_token', 255)->nullable()->after('total_tagihan');
            $table->string('metode_pembayaran_dipilih', 50)->nullable()->after('snap_token');
            $table->text('catatan_pesanan')->nullable()->after('metode_pembayaran_dipilih');
            $table->foreignId('alamat_pengiriman_id')->nullable()->constrained('alamat_pengiriman', 'id_alamat')->nullOnDelete()->after('user_id');
        });

        Schema::table('pembayaran', function (Blueprint $table) {
            $table->string('transaction_id', 100)->nullable()->unique()->after('pesanan_id');
            $table->string('kode_pesanan', 64)->nullable()->index()->after('transaction_id');
            $table->string('bank', 50)->nullable()->after('metode_bayar');
            $table->string('va_number', 100)->nullable()->after('bank');
            $table->string('bill_key', 100)->nullable()->after('va_number');
            $table->string('biller_code', 100)->nullable()->after('bill_key');
            $table->text('qr_code_url')->nullable()->after('biller_code');
            $table->json('payload_notifikasi')->nullable()->after('status_bayar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropForeign(['alamat_pengiriman_id']);
            $table->dropColumn([
                'kode_pesanan',
                'snap_token',
                'metode_pembayaran_dipilih',
                'catatan_pesanan',
                'alamat_pengiriman_id',
            ]);
        });

        Schema::table('pembayaran', function (Blueprint $table) {
            $table->dropColumn([
                'transaction_id',
                'kode_pesanan',
                'bank',
                'va_number',
                'bill_key',
                'biller_code',
                'qr_code_url',
                'payload_notifikasi',
            ]);
        });
    }
};

