<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;
    // Nama tabel di database (opsional jika nama tabelnya 'bukus')
    protected $table = 'bukus';

    // Kolom yang boleh diisi secara massal (Mass Assignment)
    // Ini sudah sesuai dengan kolom di database phpMyAdmin Anda
    protected $fillable = [
        'judul', 
        'penulis', 
        'genre', 
        'cover', 
        'stok'
    ];
}
