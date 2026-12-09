<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            $table->dropForeign(['pelanggan_id']);
            $table->foreignId('pelanggan_id')->nullable()->change();
            $table->foreign('pelanggan_id')
                ->references('id')
                ->on('pelanggan')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (DB::table('transaksi')->whereNull('pelanggan_id')->exists()) {
            throw new RuntimeException('Rollback ditolak: ada riwayat transaksi yang sudah tidak memiliki data pelanggan.');
        }

        Schema::table('transaksi', function (Blueprint $table) {
            $table->dropForeign(['pelanggan_id']);
            $table->foreignId('pelanggan_id')->nullable(false)->change();
            $table->foreign('pelanggan_id')
                ->references('id')
                ->on('pelanggan');
        });
    }
};
