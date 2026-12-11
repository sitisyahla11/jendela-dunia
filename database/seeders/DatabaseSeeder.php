<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'username' => 'admin',
            'email' => 'admin@jendeladunia.com',
            'password' => Hash::make('password123'),
            'nama_lengkap' => 'Administrator Utama',
            'alamat' => 'Kantor Perpustakaan Jendela Dunia',
            'role' => 'admin',
        ]);

        User::create([
            'username' => 'petugas',
            'email' => 'petugas@jendeladunia.com',
            'password' => Hash::make('password123'),
            'nama_lengkap' => 'Petugas Perpustakaan',
            'alamat' => 'Meja Layanan Jendela Dunia',
            'role' => 'petugas',
        ]);
    }
}