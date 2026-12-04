
@extends('admin.layouts.app')

@section('title', 'Laporan PDF - Cikal Barokah')
@section('page-heading', 'Laporan PDF')

@section('content')

<div class="row g-4">

    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-2">Laporan Data Usaha</h5>

                <p class="text-muted mb-0">
                    Pilih jenis laporan yang ingin dicetak atau diunduh.
                </p>
            </div>
        </div>
    </div>

    <!-- LAPORAN ARTIKEL -->
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold">Laporan Artikel</h5>

                <p class="text-muted">
                    Cetak seluruh data artikel dan berita.
                </p>

                <h3 class="fw-bold">
                    {{ \App\Models\Article::count() }}
                </h3>

                <a href="{{ route('admin.reports.pdf', ['type' => 'artikel']) }}"
                   class="btn btn-warning fw-semibold w-100"
                   target="_blank">
                    Cetak PDF
                </a>
            </div>
        </div>
    </div>

    <!-- LAPORAN LAYANAN -->
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold">Laporan Layanan</h5>

                <p class="text-muted">
                    Cetak seluruh data layanan usaha.
                </p>

                <h3 class="fw-bold">
                    {{ \App\Models\Service::count() }}
                </h3>

                <a href="{{ route('admin.reports.pdf', ['type' => 'layanan']) }}"
                   class="btn btn-warning fw-semibold w-100"
                   target="_blank">
                    Cetak PDF
                </a>
            </div>
        </div>
    </div>

    <!-- LAPORAN PRODUK -->
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold">Laporan Produk</h5>

                <p class="text-muted">
                    Cetak seluruh data produk usaha.
                </p>

                <h3 class="fw-bold">
                    {{ \App\Models\Product::count() }}
                </h3>

                <a href="{{ route('admin.reports.pdf', ['type' => 'produk']) }}"
                   class="btn btn-warning fw-semibold w-100"
                   target="_blank">
                    Cetak PDF
                </a>
            </div>
        </div>
    </div>

    <!-- LAPORAN GALERI -->
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold">Laporan Galeri</h5>

                <p class="text-muted">
                    Cetak seluruh dokumentasi hasil percetakan.
                </p>

                <h3 class="fw-bold">
                    {{ \App\Models\Gallery::count() }}
                </h3>

                <a href="{{ route('admin.reports.pdf', ['type' => 'galeri']) }}"
                   class="btn btn-warning fw-semibold w-100"
                   target="_blank">
                    Cetak PDF
                </a>
            </div>
        </div>
    </div>

    <!-- LAPORAN SEMUA -->
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold">Laporan Semua</h5>

                <p class="text-muted">
                    Cetak gabungan artikel, layanan, produk, dan galeri.
                </p>

                <h3 class="fw-bold">Semua Data</h3>

                <a href="{{ route('admin.reports.pdf', ['type' => 'semua']) }}"
                   class="btn btn-dark fw-semibold w-100"
                   target="_blank">
                    Cetak PDF
                </a>
            </div>
        </div>
    </div>

</div>

@endsection
