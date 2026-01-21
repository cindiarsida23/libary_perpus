@extends('petugas.dashboard')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark"><i class="fas fa-exchange-alt"></i> Sirkulasi Perpustakaan</h1>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title">Transaksi Peminjaman & Pengembalian</h3>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="icon fas fa-info"></i> Fitur sirkulasi digunakan untuk mencatat buku yang dipinjam oleh santri.
                </div>
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>ID Pinjam</th>
                            <th>Nama Peminjam</th>
                            <th>Judul Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>TRX-001</td>
                            <td>Ahmad Santri</td>
                            <td>Kitab Safinatun Najah</td>
                            <td>2025-12-22</td>
                            <td><span class="badge badge-primary">Dipinjam</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection