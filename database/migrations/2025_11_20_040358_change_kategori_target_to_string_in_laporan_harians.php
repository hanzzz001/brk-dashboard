<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_harians', function (Blueprint $table) {
            // Ubah kolom kategori_target jadi String bebas (bukan Enum lagi)
            $table->string('kategori_target')->change();
        });
    }

    public function down(): void
    {
        Schema::table('laporan_harians', function (Blueprint $table) {
            // Kembalikan ke Enum jika di-rollback (Hati-hati data bisa hilang)
            // $table->enum('kategori_target', ['Perorangan', 'Instansi'])->change();
        });
    }
};