<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\SirkulasiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PeminjamController;

// 1. Redirect Halaman Utama ke Login
Route::get('/', function () {
    return redirect('/login');
});

// 2. Rute Autentikasi (Hanya untuk tamu/guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Rute Logout (Bisa diakses semua user yang login)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Rute Khusus Petugas (Administrator)
Route::middleware(['auth', 'role:petugas'])->group(function () {
    // Dashboard Utama
    Route::get('/dashboard-petugas', [AuthController::class, 'dashboardPetugas'])->name('petugas.dashboard');
    
    // Master Data Buku
    Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
    // Tambahkan ini agar route create, edit, store, dll otomatis terbuat
    Route::resource('buku', BukuController::class);

    // Master Data Anggota (Lengkap dengan CRUD)
    Route::get('/anggota', [AnggotaController::class, 'index'])->name('anggota.index');
    Route::post('/anggota/store', [AnggotaController::class, 'store'])->name('anggota.store');
    Route::put('/anggota/update/{id}', [AnggotaController::class, 'update'])->name('anggota.update');
    Route::delete('/anggota/delete/{id}', [AnggotaController::class, 'destroy'])->name('anggota.destroy');
    
    // Sirkulasi & Laporan
    Route::get('/sirkulasi', [SirkulasiController::class, 'index'])->name('sirkulasi.index');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    // Route untuk memproses cetak PDF berdasarkan filter tanggal
Route::get('/laporan/sirkulasi/pdf', [App\Http\Controllers\SirkulasiController::class, 'cetakPdf'])->name('laporan.sirkulasi.pdf');
});

// 4. Rute Khusus Peminjam (Santri/Siswa)
Route::middleware(['auth', 'role:peminjam'])->group(function () {
    // Katalog & Dashboard
    Route::get('/dashboard-peminjam', [PeminjamController::class, 'index'])->name('peminjam.dashboard');
    
    // Transaksi Pinjam Buku (Proses POST)
    Route::post('/pinjam-buku/{id}', [PeminjamController::class, 'pinjamBuku'])->name('pinjam.buku');
    
    // Riwayat Pinjaman & Denda
    Route::get('/pinjaman-saya', [PeminjamController::class, 'pinjamanSaya'])->name('peminjam.pinjaman');
    Route::post('/kembalikan-buku/{id}', [PeminjamController::class, 'kembalikanBuku'])->name('peminjam.kembalikan');

});