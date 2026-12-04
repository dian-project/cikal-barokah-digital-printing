
@extends('layouts.public')

@section('title', 'Beranda - Cikal Barokah Digital Printing')

@push('styles')
<style>
    
/* HERO */
.hero {
    background:
        linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.65)),
        url("{{ asset('assets/images/background.png') }}");

    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;

    color: #ffffff;
    padding: 100px 0;
    min-height: 450px;

    display: flex;
    align-items: center;
}

.hero h1 {
    font-size: 48px;
    font-weight: 800;
}

.hero h1 span {
    color: #F5C400;
}

.hero p {
    font-size: 18px;
    color: #dddddd;
}


    /* KARTU */
    .home-card {
        border: none;
        border-radius: 10px;
        overflow: hidden;
        transition: 0.3s;
    }

    .home-card:hover {
        transform: translateY(-5px);
    }

    .home-card img {
        width: 100%;
        height: 210px;
        object-fit: cover;
    }

    .home-section {
        padding: 65px 0;
    }

    .section-link {
        color: #171717;
        font-weight: bold;
        text-decoration: none;
    }

    .section-link:hover {
        color: #d6a900;
    }

    @media (max-width: 768px) {
        .hero {
            padding: 70px 0;
        }

        .hero h1 {
            font-size: 34px;
        }
    }
</style>
@endpush

@section('content')

    <!-- HERO -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-9">

                    <h1>
                        Solusi Percetakan
                        <span>Berkualitas</span>
                    </h1>

                    <p class="mt-3">
                        Cikal Barokah Digital Printing melayani berbagai
                        kebutuhan percetakan untuk individu, UMKM,
                        dan perusahaan.
                    </p>

                    <a href="{{ route('catalog.services') }}"
                       class="btn btn-kuning btn-lg mt-3">
                        Lihat Layanan Kami
                    </a>

                </div>
            </div>
        </div>
    </section>

    <!-- PRODUK PILIHAN -->
    <section class="home-section">
        <div class="container">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title mb-0">Produk Pilihan</h2>

                <a href="{{ route('catalog.products') }}"
                   class="section-link">
                    Lihat Produk
                </a>
            </div>

            <div class="row">

                @forelse ($products as $product)
                    <div class="col-md-4 mb-4">

                        <div class="card home-card shadow-sm h-100">

                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     alt="{{ $product->name }}">
                            @endif

                            <div class="card-body">

                                <h5 class="fw-bold">
                                    {{ $product->name }}
                                </h5>

                                <p>
                                    {{ \Illuminate\Support\Str::limit($product->description, 100) }}
                                </p>

                                @if ($product->price !== null)
                                    <strong>
                                        Rp{{ number_format($product->price, 0, ',', '.') }}
                                    </strong>
                                @endif

                            </div>
                        </div>

                    </div>
                @empty
                    <div class="col-12">
                        <p>Belum ada produk yang ditampilkan.</p>
                    </div>
                @endforelse

            </div>
        </div>
    </section>

    <!-- ARTIKEL TERBARU -->
    <section class="home-section bg-white">
        <div class="container">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title mb-0">Artikel Terbaru</h2>

                <a href="{{ url('/artikel') }}"
                   class="section-link">
                    Lihat Semua Artikel
                </a>
            </div>

            <div class="row">

                @forelse ($articles as $article)
                    <div class="col-md-4 mb-4">

                        <div class="card home-card shadow-sm h-100">

                            @if ($article->image)
                                <img src="{{ asset('storage/' . $article->image) }}"
                                     alt="{{ $article->title }}">
                            @endif

                            <div class="card-body">

                                <h5 class="fw-bold">
                                    <a href="{{ route('articles.show', $article->slug) }}"
                                       class="text-dark text-decoration-none">
                                        {{ $article->title }}
                                    </a>
                                </h5>

                                <p>
                                    {{ \Illuminate\Support\Str::limit(strip_tags($article->content), 120) }}
                                </p>

                                @if ($article->published_at)
                                    <small class="text-muted">
                                        {{ $article->published_at->format('d M Y') }}
                                    </small>
                                @endif

                            </div>
                        </div>

                    </div>
                @empty
                    <div class="col-12">
                        <p>Belum ada artikel yang diterbitkan.</p>
                    </div>
                @endforelse

            </div>
        </div>
    </section>


@endsection
