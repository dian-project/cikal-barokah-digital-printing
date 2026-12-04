@extends('admin.layouts.app')

@section('title', 'Dashboard Admin - Cikal Barokah')
@section('page-heading', 'Dashboard')

@section('content')

<div class="mb-4">
    <h5 class="fw-bold">Selamat Datang, Administrator!</h5>
    <p class="text-muted">
        Selamat datang di halaman administrasi Cikal Barokah Digital Printing.
    </p>
</div>

<!-- Statistik -->
<div class="row g-3 mb-4">

    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-1">Total Artikel</p>
                <h2 class="fw-bold">{{ $totalArticles }}</h2>
                <span class="badge text-bg-warning">Artikel & Berita</span>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-1">Total Layanan</p>
                <h2 class="fw-bold">{{ $totalServices }}</h2>
                <span class="badge text-bg-warning">Layanan</span>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-1">Total Produk</p>
                <h2 class="fw-bold">{{ $totalProducts }}</h2>
                <span class="badge text-bg-warning">Produk</span>
            </div>
        </div>
    </div>

</div>

<!-- Menu Cepat -->
<div class="card border-0 shadow-sm">
    <div class="card-body">

        <h5 class="fw-bold mb-3">Menu Pengelolaan</h5>

        <div class="row g-3">

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('admin.articles.index') }}"
                   class="btn btn-outline-dark w-100 py-3">
                    Kelola Artikel
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('admin.services.index') }}"
                   class="btn btn-outline-dark w-100 py-3">
                    Kelola Layanan
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="#" class="btn btn-outline-dark w-100 py-3">
                    Kelola Produk
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="#" class="btn btn-outline-dark w-100 py-3">
                    Kelola Galeri
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="#" class="btn btn-outline-dark w-100 py-3">
                    Kelola Profil Usaha
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="#" class="btn btn-outline-dark w-100 py-3">
                    Laporan PDF
                </a>
            </div>

        </div>

    </div>
</div>

@endsection
