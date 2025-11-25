<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanHarian extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi
    protected $fillable = [
        'user_id',
        'tanggal',
        'supervisi',
        'kategori_target',
        'nama_target',
        'jenis_pekerjaan',
        'no_telepon',
        'hasil_kunjungan',
        'foto_dokumentasi',
        'status', // << TAMBAHKAN INI
    ];

    // Relasi: Laporan ini milik siapa? (Milik User/AO)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}