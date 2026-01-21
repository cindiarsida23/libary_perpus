<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat Akun Petugas
        User::create([
            'name'     => 'Admin Madrasah',
            'email'    => 'petugas@madrasah.com',
            'password' => Hash::make('password123'), // Ganti sesuai keinginan
            'role'     => 'petugas',
        ]);

        // Membuat Akun Peminjam (Siswa/Santri)
        User::create([
            'name'     => 'Ahmad Santri',
            'email'    => 'peminjam@madrasah.com',
            'password' => Hash::make('password123'),
            'role'     => 'peminjam',
        ]);
    }
}
