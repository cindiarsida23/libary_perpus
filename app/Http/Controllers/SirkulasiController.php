<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sirkulasi; // Pastikan Model Sirkulasi sudah ada
use Barryvdh\DomPDF\Facade\Pdf; // Library PDF

class SirkulasiController extends Controller
{
    public function index() {
        return view('petugas.sirkulasi.index');
    }

    // Tambahkan fungsi baru di bawahnya tanpa menghapus index()
    public function cetakPdf(Request $request)
    {
        $dari = $request->query('dari_tanggal');
    $sampai = $request->query('sampai_tanggal');

    // Mengambil data sirkulasi dengan relasi user dan buku
    $dataSirkulasi = Sirkulasi::with(['user', 'buku']) // Ganti 'anggota' menjadi 'user'
        ->whereBetween('tanggal_pinjam', [$dari, $sampai])
        ->get();

        $pdf = Pdf::loadView('petugas.laporan.pdf_sirkulasi', [
            'data' => $dataSirkulasi,
            'dari' => $dari,
            'sampai' => $sampai
        ]);

        return $pdf->stream('Laporan-Sirkulasi.pdf');
    }
}