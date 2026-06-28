<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Pegawai;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // 1. Seeding Akun Admin 
        Admin::create([
            'username' => 'adminbpbd',
            'password' => Hash::make('password123'),
        ]);

        // 2. Seeding Akun Pegawai (Tambahin no_hp di sini)
        Pegawai::create([
            'nama'     => 'Fathur',
            'nik'      => '1234567890123456',
            'no_hp'    => '081234567890',
            'password' => Hash::make('password123'),
        ]);
    }
}