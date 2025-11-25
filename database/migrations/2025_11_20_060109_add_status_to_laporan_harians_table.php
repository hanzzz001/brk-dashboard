<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_harians', function (Blueprint $table) {
            // Tambahkan kolom status dengan default 'pending'
            // Kita taruh setelah kolom 'foto_dokumentasi'
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->after('foto_dokumentasi');
        });
    }

    public function down(): void
    {
        Schema::table('laporan_harians', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};