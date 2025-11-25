<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PimpinanSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Mohd Zamroni Fathoni',
            'email' => 'roni@brksyariah.co.id', // Email Pak Roni
            'password' => Hash::make('pimpinan123'), // Password Default
            'role' => 'pimpinan', // Role Baru!
            'nik' => '0101010101',
            'unit_kantor' => 'Cabang Pekanbaru Sudirman',
        ]);
    }
}