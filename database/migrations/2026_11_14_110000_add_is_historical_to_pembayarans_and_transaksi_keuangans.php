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
        if (Schema::hasTable('pembayarans') && !Schema::hasColumn('pembayarans', 'is_historical')) {
            Schema::table('pembayarans', function (Blueprint $table) {
                $table->boolean('is_historical')->default(false)->index()->after('status');
            });
        }

        if (Schema::hasTable('transaksi_keuangans') && !Schema::hasColumn('transaksi_keuangans', 'is_historical')) {
            Schema::table('transaksi_keuangans', function (Blueprint $table) {
                $table->boolean('is_historical')->default(false)->index()->after('status');
            });
        }

        if (Schema::hasTable('tagihans') && !Schema::hasColumn('tagihans', 'is_historical')) {
            Schema::table('tagihans', function (Blueprint $table) {
                $table->boolean('is_historical')->default(false)->index()->after('status');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('pembayarans') && Schema::hasColumn('pembayarans', 'is_historical')) {
            Schema::table('pembayarans', function (Blueprint $table) {
                $table->dropColumn('is_historical');
            });
        }

        if (Schema::hasTable('transaksi_keuangans') && Schema::hasColumn('transaksi_keuangans', 'is_historical')) {
            Schema::table('transaksi_keuangans', function (Blueprint $table) {
                $table->dropColumn('is_historical');
            });
        }

        if (Schema::hasTable('tagihans') && Schema::hasColumn('tagihans', 'is_historical')) {
            Schema::table('tagihans', function (Blueprint $table) {
                $table->dropColumn('is_historical');
            });
        }
    }
};

