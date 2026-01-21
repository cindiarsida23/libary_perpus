@extends('petugas.dashboard')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <h1 class="m-0 text-dark"><i class="fas fa-edit"></i> Edit Data Buku</h1>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <div class="card card-outline card-warning">
            <div class="card-header">
                <h3 class="card-title">Form Perubahan Data: {{ $buku->judul }}</h3>
            </div>
            <form action="{{ route('buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label>Judul Buku</label>
                        <input type="text" name="judul" class="form-control" value="{{ $buku->judul }}" required>
                    </div>
                    <div class="form-group">
                        <label>Penulis</label>
                        <input type="text" name="penulis" class="form-control" value="{{ $buku->penulis }}" required>
                    </div>
                    <div class="form-group">
                        <label>Genre / Kategori</label>
                        <input type="text" name="genre" class="form-control" value="{{ $buku->genre }}" required>
                    </div>
                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number" name="stok" class="form-control" value="{{ $buku->stok }}" required>
                    </div>
                    <div class="form-group">
                        <label>Cover Saat Ini</label><br>
                        @if($buku->cover)
                            <img src="{{ asset('storage/cover/'.$buku->cover) }}" width="100" class="mb-2 img-thumbnail">
                        @else
                            <p class="text-muted">Tidak ada cover</p>
                        @endif
                        <input type="file" name="cover" class="form-control-file">
                        <small class="text-muted">Pilih file baru jika ingin mengganti cover</small>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">Update Data</button>
                    <a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection