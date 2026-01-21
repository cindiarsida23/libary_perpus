<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage; // Tambahkan ini untuk pengelolaan file

class AnggotaController extends Controller
{
    public function index()
    {
        // Mengambil semua user yang rolenya 'peminjam'
        $anggota = User::where('role', 'peminjam')->get();
        return view('petugas.anggota.index', compact('anggota'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048' // Validasi foto baru
        ]);

        // 2. Siapkan Data
        $data = $request->all();
        $data['password'] = Hash::make($request->password);
        $data['role'] = 'peminjam';

        // 3. Logika Upload Foto (Gabungan kode baru)
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFile = time() . "_" . $file->getClientOriginalName();
            
            // Simpan ke storage/app/public/anggota
            $file->storeAs('public/anggota', $namaFile);
            $data['foto'] = $namaFile;
        }

        // 4. Simpan ke Database
        User::create($data);

        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        // Tambahkan Logika Update Foto di sini agar sinkron
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($user->foto) {
                Storage::delete('public/anggota/' . $user->foto);
            }

            $file = $request->file('foto');
            $namaFile = time() . "_" . $file->getClientOriginalName();
            $file->storeAs('public/anggota', $namaFile);
            $user->foto = $namaFile;
        }

        $user->save();

        return redirect()->back()->with('success', 'Data anggota berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Hapus file foto dari storage sebelum hapus data di database
        if ($user->foto) {
            Storage::delete('public/anggota/' . $user->foto);
        }

        $user->delete();
        return redirect()->back()->with('success', 'Anggota berhasil dihapus!');
    }
}