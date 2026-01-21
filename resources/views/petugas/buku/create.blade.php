@extends('petugas.dashboard')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark"><i class="fas fa-plus"></i> Tambah Buku Baru</h1>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title">Form Input Buku</h3>
            </div>
            <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="judul">Judul Buku</label>
                        <input type="text" name="judul" class="form-control" placeholder="Contoh: Bina Fiqih MI Kelas 6" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="penulis">Penulis</label>
                        <input type="text" name="penulis" class="form-control" placeholder="Nama penulis" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="genre">Genre / Kategori</label>
                        <input type="text" name="genre" class="form-control" placeholder="Contoh: Fiqih, Sejarah, Sains" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="stok">Stok</label>
                        <input type="number" name="stok" class="form-control" placeholder="Jumlah buku" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="cover">Cover Buku</label>
                        <input type="file" name="cover" class="form-control-file">
                        <small class="text-muted">Format: jpg, png, jpeg. Maks: 2MB</small>
                    </div>
                </div>
                
                <div class="card-footer">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Simpan Data
                    </button>
                    <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection