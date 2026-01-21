@extends('petugas.dashboard')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <h1 class="m-0 text-dark">Data Master Buku</h1>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <a href="{{ route('buku.create') }}" class="btn btn-success">
                    <i class="fas fa-plus"></i> Tambah Buku
                </a>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style="width: 50px">No</th>
                            <th style="width: 80px">Cover</th> <th>Judul</th>
                            <th>Penulis</th>
                            <th>Genre</th>
                            <th>Stok</th>
                            <th style="width: 150px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dataBuku as $no => $buku)
                        <tr>
                            <td>{{ $no + 1 }}</td>
                            <td>
                                @if($buku->cover)
                                    <img src="{{ asset('storage/cover/' . $buku->cover) }}" width="60" class="img-thumbnail" alt="Cover">
                                @else
                                    <span class="badge badge-secondary">No Cover</span>
                                @endif
                            </td>
                            <td>{{ $buku->judul }}</td>
                            <td>{{ $buku->penulis }}</td>
                            <td>{{ $buku->genre }}</td>
                            <td>{{ $buku->stok }}</td>
                            <td>
                                <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>

                                <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection