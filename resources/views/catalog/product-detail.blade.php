
@extends('layouts.public')

@section('title', $product->name . ' - Cikal Barokah Digital Printing')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <a href="{{ route('catalog.products') }}"
           class="btn btn-outline-dark">
            &larr; Kembali ke Produk
        </a>
    </div>

    <div class="row g-4 align-items-center">
        <div class="col-md-6">
            @if($product->image)
                <img
                    src="{{ asset('storage/' . $product->image) }}"
                    alt="{{ $product->name }}"
                    class="img-fluid rounded shadow"
                    style="width: 100%; max-height: 450px; object-fit: cover;"
                >
            @else
                <div class="bg-light rounded d-flex align-items-center justify-content-center"
                     style="height: 350px;">
                    Tidak ada gambar produk
                </div>
            @endif
        </div>

        <div class="col-md-6">
            <h1 class="fw-bold">{{ $product->name }}</h1>

            @if($product->price !== null)
                <h3 class="fw-bold text-warning my-3">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </h3>
            @endif

            <hr>

            <h5>Deskripsi Produk</h5>

            <p class="text-muted">
                {{ $product->description ?? 'Belum ada deskripsi produk.' }}
            </p>

            <a href="https://wa.me/6282111036740?text={{ urlencode('Halo Cikal Barokah, saya ingin bertanya tentang produk ' . $product->name) }}"
               target="_blank"
               class="btn btn-success mt-3">
                Hubungi WhatsApp
            </a>
        </div>
    </div>
</div>
@endsection
