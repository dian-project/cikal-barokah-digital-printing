
@extends('layouts.public')

@section('title', 'Produk - Cikal Barokah Digital Printing')

@section('content')

<section class="py-5">
    <div class="container">

        <!-- JUDUL HALAMAN -->
        <div class="mb-5">
            <h1 class="fw-bold">Produk Kami</h1>
            <p class="text-muted">
                Temukan berbagai produk percetakan berkualitas.
            </p>
        </div>

        <!-- PENCARIAN PRODUK -->
        <form action="{{ route('catalog.products') }}" method="GET" class="mb-4">
            <div class="input-group">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari produk percetakan..."
                       value="{{ $search ?? '' }}">

                <button type="submit" class="btn btn-warning">
                    Cari
                </button>

                <a href="{{ route('catalog.products') }}"
                   class="btn btn-dark">
                    Reset
                </a>
            </div>
        </form>

        <!-- CARD PRODUK -->
        <div class="row">

            @forelse ($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">

                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 class="card-img-top"
                                 style="height: 220px; object-fit: cover;"
                                 alt="{{ $product->name }}">
                        @endif

                        <div class="card-body">
                            <h5 class="fw-bold">{{ $product->name }}</h5>

                            <p>{{ $product->description }}</p>

                            @if ($product->price !== null)
                                <h6 class="fw-bold">
                                    Rp{{ number_format($product->price, 0, ',', '.') }}
                                </h6>
                            @endif

                            <a href="{{ route('catalog.products.show', $product->id) }}"
                               class="btn btn-dark">
                                Lihat Detail
                            </a>

                            <a href="https://wa.me/6282111036740?text={{ urlencode('Halo Cikal Barokah, saya ingin memesan produk ' . $product->name) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn btn-kuning">
                                Pesan Sekarang
                            </a>
                        </div>

                    </div>
                </div>

            @empty
                <div class="col-12 text-center">
                    <p>Belum ada produk yang tersedia.</p>
                </div>
            @endforelse

        </div>

    </div>
</section>

@endsection
