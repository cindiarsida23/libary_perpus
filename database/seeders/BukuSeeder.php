<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        Buku::create([
            'judul' => 'Bina Fiqih MI Kelas 6',
            'penulis' => 'Tim Bina Karya',
            'genre' => 'Fiqih',
            'cover' => 'kelas 6.jpg', // Pastikan file ini ada di public/img/
            'stok' => 10,
        ]);

        Buku::create([
            'judul' => 'Sejarah Kebudayaan Islam',
            'penulis' => 'Kemenag',
            'genre' => 'Sejarah',
            'cover' => 'ski.jpg', // Pastikan file ini ada di public/img/
            'stok' => 5,
        ]);
        
        Buku::create([
            'judul' => 'Akidah Akhlak',
            'penulis' => 'Kemenag',
            'genre' => 'Akidah',
            'cover' => 'akidah.jpg',
            'stok' => 8,
        ]);
    }
}