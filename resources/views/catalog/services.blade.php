
@extends('layouts.public')

@section('title', 'Layanan - Cikal Barokah Digital Printing')

@section('content')

<section class="py-5">
    <div class="container">

        <!-- JUDUL HALAMAN -->
        <div class="mb-5">
            <h1 class="fw-bold">Layanan Percetakan Kami</h1>
            <p class="text-muted">
                Berbagai solusi percetakan untuk kebutuhan pribadi,
                UMKM, dan perusahaan.
            </p>
        </div>

        <!-- PENCARIAN LAYANAN -->
        <form action="{{ route('catalog.services') }}" method="GET" class="mb-4">
            <div class="input-group">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari layanan percetakan..."
                       value="{{ $search ?? '' }}">

                <button type="submit" class="btn btn-warning">
                    Cari
                </button>

                <a href="{{ route('catalog.services') }}"
                   class="btn btn-dark">
                    Reset
                </a>
            </div>
        </form>

        <!-- CARD LAYANAN -->
        <div class="row">

            @forelse ($services as $service)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">

                        @if ($service->image)
                            <img src="{{ asset('storage/' . $service->image) }}"
                                 class="card-img-top"
                                 style="height: 220px; object-fit: cover;"
                                 alt="{{ $service->name }}">
                        @endif

                        <div class="card-body">
                            <h5 class="fw-bold">{{ $service->name }}</h5>

                            <p>{{ $service->description }}</p>

                            <a href="https://wa.me/6282111036740?text={{ urlencode('Halo Cikal Barokah, saya ingin bertanya tentang layanan ' . $service->name) }}"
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
                    <p>Belum ada layanan yang tersedia.</p>
                </div>
            @endforelse

        </div>

    </div>
</section>

@endsection
