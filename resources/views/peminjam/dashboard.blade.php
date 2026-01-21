<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>E-Library  | Peminjam Perpustakaan</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <style>
    .main-sidebar { background-color: #1b5e20 !important; } /* Hijau Madrasah */
    .brand-link { background-color: #2e7d32 !important; }
  </style>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>

    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <div class="nav-link">
          <span class="badge badge-danger p-2">
            <i class="fas fa-hand-holding-usd"></i> 
            Aturan Denda: Rp 2.000/hari + Bonus Rp 1.000 per 3 hari telat
          </span>
        </div>
      </li>
    </ul>
  </nav>

  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="#" class="brand-link">
      <span class="brand-text font-weight-light ml-3">E-Library <b>MIN 7</b></span>
    </a>

    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="info">
          <a href="#" class="d-block">{{ Auth::user()->name }}</a>
          <span class="badge badge-warning text-uppercase" style="font-size: 10px;">{{ Auth::user()->role }}</span>
        </div>
      </div>

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
          <li class="nav-item">
            <a href="{{ route('peminjam.dashboard') }}" class="nav-link {{ Request::is('dashboard-peminjam') ? 'active' : '' }}">
              <i class="nav-icon fas fa-book"></i>
              <p>Katalog Buku</p>
            </a>
          </li>

          <li class="nav-header">KATALOG PER GENRE</li>
          @foreach($genres as $g)
          <li class="nav-item">
            <a href="{{ route('peminjam.dashboard', ['genre' => $g->genre]) }}" class="nav-link">
              <i class="far fa-circle nav-icon text-info"></i>
              <p>{{ $g->genre ?? 'Umum' }}</p>
            </a>
          </li>
          @endforeach

          <li class="nav-header">TRANSAKSI</li>
          <li class="nav-item">
            <a href="{{ route('peminjam.pinjaman') }}" class="nav-link {{ Request::is('pinjaman-saya') ? 'active' : '' }}">
              <i class="nav-icon fas fa-history"></i>
              <p>Pinjaman Saya</p>
            </a>
          </li>

          <li class="nav-item mt-4">
            <a href="#" class="nav-link text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>Logout</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="icon fas fa-check"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="icon fas fa-ban"></i> {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <h1 class="m-0 text-dark">Ahlan wa Sahlan, <b>{{ Auth::user()->name }}</b>!</h1>
      </div>
    </div>

    <div class="content">
      <div class="container-fluid">
        
        @if(Request::is('dashboard-peminjam'))
        <div class="row">
          <div class="col-md-4">
            <div class="info-box shadow-sm">
              <span class="info-box-icon bg-info"><i class="fas fa-book"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Buku Dipinjam</span>
                <span class="info-box-number">2</span>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="info-box shadow-sm">
              <span class="info-box-icon bg-success"><i class="fas fa-check-circle"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Dikembalikan</span>
                <span class="info-box-number">12</span>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="info-box shadow-sm">
              <span class="info-box-icon bg-danger"><i class="fas fa-exclamation-triangle"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Denda Anda</span>
                <span class="info-box-number">Rp 0</span>
              </div>
            </div>
          </div>
        </div>

        <div class="card card-outline card-success mt-3">
          <div class="card-header">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-search"></i> 
                Cari Koleksi Buku {{ request('genre') ? '- Genre: '.request('genre') : '' }}
            </h3>
          </div>
          <div class="card-body">
            <div class="row">
              @forelse($bukus as $buku)
              <div class="col-md-3 mt-3">
                <div class="card shadow-sm border-0 h-100">
                  <img src="{{ asset('storage/cover/' . ($buku->cover ?? 'default.jpg')) }}" class="card-img-top" style="height: 250px; object-fit: cover;" alt="Cover Buku">
                  
                  <div class="card-body text-center p-2 d-flex flex-column">
                    <h6 class="font-weight-bold mb-1">{{ $buku->judul }}</h6>
                    <span class="badge badge-info mb-2">{{ $buku->genre }}</span>
                    <p class="small text-muted mb-2">Stok: {{ $buku->stok }}</p>
                    
                    <div class="mt-auto">
                        @if($buku->stok > 0)
                            <form action="{{ route('pinjam.buku', $buku->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-primary btn-block" onclick="return confirm('Apakah Anda yakin ingin meminjam buku ini?')">
                                    Pinjam
                                </button>
                            </form>
                        @else
                            <button class="btn btn-sm btn-secondary btn-block" disabled>Stok Habis</button>
                        @endif
                    </div>
                  </div>
                </div>
              </div>
              @empty
              <div class="col-12 text-center">
                  <p class="text-muted">Tidak ada buku dalam genre ini.</p>
              </div>
              @endforelse
            </div>
          </div>
        </div>
        @endif

        @yield('content_peminjam')

      </div>
    </div>
  </div>

  <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
  </form>

  <footer class="main-footer text-center">
    <strong>Copyright &copy; 2025 <a href="#">Perpustakaan MIN 7 Ponorogo</a>.</strong>
  </footer>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>