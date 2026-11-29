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
            if (! Schema::hasColumn('pesanan', 'poin_diperoleh')) {
                $table->integer('poin_diperoleh')->default(0)->after('total_tagihan');
            }
            if (! Schema::hasColumn('pesanan', 'poin_diberikan_at')) {
                $table->timestamp('poin_diberikan_at')->nullable()->after('poin_diperoleh');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            if (Schema::hasColumn('pesanan', 'poin_diberikan_at')) {
                $table->dropColumn('poin_diberikan_at');
            }
            if (Schema::hasColumn('pesanan', 'poin_diperoleh')) {
                $table->dropColumn('poin_diperoleh');
            }
        });
    }
};

