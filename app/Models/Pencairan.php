<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pencairan extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang digunakan oleh model.
     *
     * @var string
     */
    protected $table = 'pencairans';

    /**
     * Atribut yang diizinkan untuk diisi secara massal (mass assignable).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nomor_rekening',
        'nomor_kontrak',
        'nama_nasabah',
        'tanggal_transaksi',
        'tgl_jatuh_tempo',
        'plafon',
        'sisa_baki_debet',
        'growth',
        'jenis_skim',
        'keterangan',
        'ao',
        'leader',
        'cabang_tujuan',
    ];
}

