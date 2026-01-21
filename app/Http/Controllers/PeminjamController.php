<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Sirkulasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PeminjamController extends Controller
{
    /**
     * Menampilkan Katalog Buku & Filter Genre
     */
    public function index(Request $request)
    {
        $genres = Buku::select('genre')->distinct()->get();
        $query = Buku::query();
        
        if ($request->genre) {
            $query->where('genre', $request->genre);
        }
        
        $bukus = $query->get();

        return view('peminjam.dashboard', compact('bukus', 'genres'));
    }

    /**
     * Menampilkan Daftar Pinjaman & Kalkulasi Denda Realtime
     */
    public function pinjamanSaya()
{
    // 1. Ambil data genre untuk Sidebar agar tidak error 'undefined variable'
    $genres = \App\Models\Buku::select('genre')->distinct()->get();

    // 2. Ambil data pinjaman
    $pinjaman = \App\Models\Sirkulasi::where('user_id', \Illuminate\Support\Facades\Auth::id())
                ->where('status', 'dipinjam')
                ->with('buku')
                ->get()
                ->map(function ($item) {
                    $deadline = \Carbon\Carbon::parse($item->tanggal_kembali);
                    $hariIni = \Carbon\Carbon::now();
                    
                    if ($hariIni->gt($deadline)) {
                        $selisihHari = (int) $hariIni->diffInDays($deadline);
                        $item->hari_terlambat = $selisihHari;
                        $item->total_denda = ($selisihHari * 5000) + (floor($selisihHari / 3) * 5000);
                    } else {
                        $item->hari_terlambat = 0;
                        $item->total_denda = 0;
                    }
                    return $item;
                });

    // 3. Kirimkan KEDUANYA ke view
    return view('peminjam.pinjaman', compact('pinjaman', 'genres'));
}
    /**
     * Proses Meminjam Buku
     */
    public function pinjamBuku($id)
    {
        $buku = Buku::findOrFail($id);

        if ($buku->stok <= 0) {
            return redirect()->back()->with('error', 'Maaf, stok buku sedang habis.');
        }

        $sudahPinjam = Sirkulasi::where('user_id', Auth::id())
            ->where('buku_id', $id)
            ->where('status', 'dipinjam')
            ->exists();

        if ($sudahPinjam) {
            return redirect()->back()->with('error', 'Anda masih meminjam buku ini.');
        }

        DB::transaction(function () use ($buku) {
            Sirkulasi::create([
                'user_id' => Auth::id(),
                'buku_id' => $buku->id,
                'tanggal_pinjam' => Carbon::now()->toDateString(),
                'tanggal_kembali' => Carbon::now()->addDays(7)->toDateString(),
                'status' => 'dipinjam',
            ]);

            $buku->decrement('stok');
        });

        return redirect()->route('peminjam.pinjaman')->with('success', 'Berhasil meminjam buku ' . $buku->judul);
    }

    /**
     * Proses Mengembalikan Buku
     */
    public function kembalikanBuku($id)
    {
        // Gunakan with('buku') agar query lebih efisien
        $sirkulasi = Sirkulasi::with('buku')->findOrFail($id);

        if ($sirkulasi->status !== 'dipinjam') {
            return redirect()->back()->with('error', 'Buku sudah dikembalikan sebelumnya.');
        }

        DB::transaction(function () use ($sirkulasi) {
            $deadline = Carbon::parse($sirkulasi->tanggal_kembali);
            $hariIni = Carbon::now();
            $dendaFinal = 0;

            // Hitung denda terakhir untuk disimpan ke database (opsional jika ada kolom denda)
            if ($hariIni->gt($deadline)) {
                $selisihHari = (int) $hariIni->diffInDays($deadline);
                $dendaFinal = ($selisihHari * 5000) + (floor($selisihHari / 3) * 5000);
            }

            // 1. Update status sirkulasi & simpan denda jika ada kolomnya
            $sirkulasi->update([
                'status' => 'dikembalikan',
                'tanggal_dikembalikan' => $hariIni->toDateString(),
                'denda' => $dendaFinal // Pastikan kolom 'denda' ada di tabel sirkulasis
            ]);

            // 2. Tambahkan kembali stok buku
            $sirkulasi->buku->increment('stok');
        });

        return redirect()->route('peminjam.pinjaman')->with('success', 'Buku berhasil dikembalikan!');
    }
}