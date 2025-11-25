<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus data user lama agar tidak ada duplikat saat seeder dijalankan ulang
        User::query()->delete();

        // 1. Akun Admin Utama
        User::create([
            'name' => 'Admin BRKS',
            'email' => 'admin@brksyariah.co.id',
            'password' => Hash::make('brk12345'), // Ganti dengan password yang aman
            'role' => 'admin',
        ]);

        // 2. Akun Leader 1
        User::create([
            'name' => 'Azwar Anas', // GANTI INI
            'email' => 'azwar.anas@brksyariah.co.id', // GANTI INI
            'password' => Hash::make('azwar123'), // GANTI INI
            'role' => 'admin', // Role untuk leader adalah admin
        ]);

        // 3. Akun Leader 2
        User::create([
            'name' => 'Guslino', // GANTI INI
            'email' => 'guslino.bin.ahmad@brksyariah.co.id', // GANTI INI
            'password' => Hash::make('guslino123'), // GANTI INI
            'role' => 'admin',
        ]);

        // 4. Akun Leader 3
        User::create([
            'name' => 'Dian Mayasari', // GANTI INI
            'email' => 'dianmayasari@brksyariah.co.id', // GANTI INI
            'password' => Hash::make('mayasari1234'), // GANTI INI
            'role' => 'admin',
        ]);

        // 5. Akun Leader 4
        User::create([
            'name' => 'Ade Putra Dipraja', // GANTI INI
            'email' => 'leader4@brksyariah.co.id', // GANTI INI
            'password' => Hash::make('ade12345'), // GANTI INI
            'role' => 'admin',
        ]);
    }
}
