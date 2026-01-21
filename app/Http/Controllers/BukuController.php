<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku; // Import Model Buku

class BukuController extends Controller
{
    // Menampilkan halaman utama daftar buku
    public function index()
    {
        $dataBuku = Buku::all();
        return view('petugas.buku.index', compact('dataBuku'));
    }

    // Menampilkan form tambah buku
    public function create()
    {
        return view('petugas.buku.create');
    }
    // Menampilkan halaman edit
    public function edit($id)
{
    $buku = Buku::findOrFail($id);
    return view('petugas.buku.edit', compact('buku'));
}
    // Memproses perubahan data
public function update(Request $request, $id)
{
    $request->validate([
        'judul'   => 'required',
        'penulis' => 'required',
        'genre'   => 'required',
        'stok'    => 'required|numeric',
    ]);

    $buku = Buku::findOrFail($id);
    $data = $request->all();

    if ($request->hasFile('cover')) {
        $file = $request->file('cover');
        $namaFile = time() . "_" . $file->getClientOriginalName();
        $file->storeAs('public/cover', $namaFile);
        $data['cover'] = $namaFile;
    }

    $buku->update($data);
    return redirect()->route('buku.index')->with('success', 'Data buku berhasil diperbarui');
}
    // Menghapus data
public function destroy($id)
{
    $buku = Buku::findOrFail($id);
    $buku->delete();
    return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus');
}

    // Menyimpan data buku baru ke database
    public function store(Request $request)
    {
        // Validasi disesuaikan dengan nama kolom di database Anda (image_089ec5.png)
        $request->validate([
            'judul'   => 'required',
            'penulis' => 'required',
            'genre'   => 'required',
            'stok'    => 'required|numeric',
            'cover'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->all();

        // Logika upload cover (jika ada)
        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $namaFile = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('storage/cover'), $namaFile);
            $data['cover'] = $namaFile;
        }

        Buku::create($data);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan');
    }
}