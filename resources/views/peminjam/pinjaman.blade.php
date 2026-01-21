@extends('peminjam.dashboard')

@section('content_peminjam')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="font-weight-bold"><i class="fas fa-history text-success"></i> Buku Yang Saya Pinjam</h3>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <i class="icon fas fa-check"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <i class="icon fas fa-ban"></i> {{ session('error') }}
        </div>
    @endif

    <div class="card card-outline card-success shadow-sm">
        <div class="card-header bg-white">
            <h3 class="card-title text-muted">Daftar buku yang wajib dikembalikan tepat waktu</h3>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-top-0" style="width: 35%">Judul Buku</th>
                            <th class="border-top-0">Batas Pengembalian</th>
                            <th class="border-top-0">Status</th>
                            <th class="border-top-0">Denda</th>
                            <th class="border-top-0 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pinjaman as $item)
                        <tr>
                            <td class="align-middle">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-book mr-3 text-secondary"></i>
                                    <span class="font-weight-bold text-dark">{{ $item->buku->judul }}</span>
                                </div>
                            </td>
                            <td class="align-middle">
                                <span class="text-muted">
                                    {{ \Carbon\Carbon::parse($item->tanggal_kembali)->translatedFormat('d F Y') }}
                                </span>
                            </td>
                            <td class="align-middle">
                                @if($item->hari_terlambat > 0)
                                    <span class="badge badge-danger px-3 py-2">
                                        <i class="fas fa-exclamation-circle mr-1"></i> Telat {{ $item->hari_terlambat }} Hari
                                    </span>
                                @else
                                    <span class="badge badge-success px-3 py-2">
                                        <i class="fas fa-check-circle mr-1"></i> Aman
                                    </span>
                                @endif
                            </td>
                            <td class="align-middle">
                                @if($item->total_denda > 0)
                                    <span class="text-danger font-weight-bold">
                                        Rp {{ number_format($item->total_denda, 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                <form action="{{ route('peminjam.kembalikan', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-warning shadow-sm rounded-pill px-3" 
                                            onclick="return confirm('Apakah kamu sudah selesai membaca dan ingin mengembalikan buku ini?')">
                                        <i class="fas fa-reply mr-1"></i> Kembalikan
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="mb-3 opacity-50">
                                <p class="text-muted mb-0">Wah, sepertinya kamu belum meminjam buku apapun hari ini.</p>
                                <a href="{{ route('peminjam.dashboard') }}" class="btn btn-sm btn-success mt-3 rounded-pill">Lihat Katalog</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection