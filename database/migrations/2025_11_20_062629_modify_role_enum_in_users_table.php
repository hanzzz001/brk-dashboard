<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Kita gunakan perintah SQL mentah karena mengubah ENUM di MySQL butuh trik khusus
        // Tambahkan 'pimpinan' ke dalam daftar pilihan role
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'ao', 'pimpinan') NOT NULL DEFAULT 'ao'");
    }

    public function down(): void
    {
        // Kembalikan ke semula jika di-rollback (Hati-hati data 'pimpinan' bisa error)
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'ao') NOT NULL DEFAULT 'ao'");
    }
};