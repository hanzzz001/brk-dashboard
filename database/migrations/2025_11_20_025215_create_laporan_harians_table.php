<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Update Tabel Users (Menambah NIK & Unit Kantor)
        Schema::table('users', function (Blueprint $table) {
            // Menaruh NIK setelah kolom name
            $table->string('nik')->nullable()->after('name'); 
            
            // Menaruh Unit Kantor setelah email
            $table->string('unit_kantor')->default('Cabang Pekanbaru Sudirman')->after('email');
        });

        // 2. Membuat Tabel Laporan Harians
        Schema::create('laporan_harians', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel users (Siapa yang lapor)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // Data Laporan
            $table->date('tanggal');
            $table->string('supervisi'); // Disimpan string nama Leadernya
            $table->enum('kategori_target', ['Perorangan', 'Instansi']);
            $table->string('nama_target'); // Nama Nasabah / Nama Dinas
            $table->string('jenis_pekerjaan')->nullable(); 
            $table->string('no_telepon')->nullable(); 
            $table->text('hasil_kunjungan'); // Deskripsi panjang
            $table->string('foto_dokumentasi')->nullable(); // Path file gambar
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_harians');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nik', 'unit_kantor']);
        });
    }
};