@extends('petugas.dashboard')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark"><i class="fas fa-file-alt"></i> Laporan Sirkulasi</h1>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-outline card-danger">
                    <div class="card-header">
                        <h3 class="card-title">Cetak Laporan</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('laporan.sirkulasi.pdf') }}" method="GET" target="_blank">
                            <div class="row">
                                <div class="col-md-4">
                                    <label>Dari Tanggal</label>
                                    <input type="date" name="dari_tanggal" class="form-control" required>
                                </div>
                                <div class="col-md-4">
                                    <label>Sampai Tanggal</label>
                                    <input type="date" name="sampai_tanggal" class="form-control" required>
                                </div>
                                <div class="col-md-4">
                                    <label>&nbsp;</label><br>
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-file-pdf"></i> Print PDF
                                    </button>
                                    
                                    <button type="button" class="btn btn-success">
                                        <i class="fas fa-file-excel"></i> Export Excel
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection