<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sirkulasi extends Model
{
    use HasFactory;

    // Tambahkan baris ini
    protected $fillable = [
        'user_id', 
        'buku_id', 
        'tanggal_pinjam', 
        'tanggal_kembali', 
        'tanggal_dikembalikan', 
        'status'
    ];

    // Relasi ke Buku (PENTING agar halaman Pinjaman Saya tidak error)
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }
    // TAMBAHKAN INI: Relasi ke User/Anggota sesuai kolom di file Anda (user_id)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}