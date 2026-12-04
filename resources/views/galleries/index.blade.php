
@extends('layouts.public')

@section('content')

<style>
    .gallery-section {
        background: #f4f4f4;
        min-height: 80vh;
        padding: 55px 0;
    }

    .gallery-title {
        font-weight: 800;
        color: #171717;
    }

    .gallery-title span {
        color: #eab308;
    }

    .gallery-card {
    background: #fff;
    border: none;
    border-radius: 12px;
    overflow: hidden;
    height: 100%;
    transition: .3s;
    }
    .gallery-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 22px rgba(0,0,0,.12);
    }

    .gallery-image {
    width: 100%;
    height: 230px;
    object-fit: cover;
    transition: transform .4s ease;
    }

    .gallery-card:hover .gallery-image {
    transform: scale(1.05);
    }

    .gallery-category {
        display: inline-block;
        background: #fff3cd;
        color: #856404;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .gallery-filter {
        max-width: 300px;
    }
</style>

<section class="gallery-section">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="gallery-title">GALERI <span>KAMI</span></h2>
            <p class="text-muted">
                Dokumentasi hasil pekerjaan Cikal Barokah Digital Printing.
                Kualitas dan kreativitas dalam setiap cetakan.
            </p>
        </div>

        <div class="d-flex justify-content-center mb-4">
            <form action="{{ route('galleries.public.index') }}"
                  method="GET"
                  class="gallery-filter w-100">

                <select name="category"
                        class="form-select"
                        onchange="this.form.submit()">

                    <option value="">Semua Kategori</option>

                    @foreach ($categories as $category)
                        <option value="{{ $category }}"
                            {{ request('category') == $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                    @endforeach

                </select>
            </form>
        </div>

        <div class="row g-4">

            @forelse ($galleries as $gallery)

                <div class="col-md-6 col-lg-4">
                    <div class="card gallery-card shadow-sm">

                        <img
    src="{{ asset('storage/' . $gallery->image) }}"
    alt="{{ $gallery->title }}"
    class="gallery-image"
    data-bs-toggle="modal"
    data-bs-target="#galleryModal{{ $gallery->id }}"
    style="cursor: pointer;"
                        >

                        <div class="card-body p-3">

                            <span class="gallery-category">
                                {{ $gallery->category }}
                            </span>

                            <h5 class="fw-bold mt-3 mb-2">
                                {{ $gallery->title }}
                            </h5>

                            <p class="text-muted mb-0">
                                {{ $gallery->description ?? 'Hasil pekerjaan Cikal Barokah Digital Printing.' }}
                            </p>

                                                </div>
                    </div>

                    {{-- POPUP FOTO GALERI --}}
                    <div class="modal fade"
                         id="galleryModal{{ $gallery->id }}"
                         tabindex="-1">

                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content bg-dark">

                                <div class="modal-header border-0">
                                    <h5 class="modal-title text-white">
                                        {{ $gallery->title }}
                                    </h5>

                                    <button type="button"
                                            class="btn-close btn-close-white"
                                            data-bs-dismiss="modal">
                                    </button>
                                </div>

                                <div class="modal-body text-center">
                                    <img
                                        src="{{ asset('storage/' . $gallery->image) }}"
                                        alt="{{ $gallery->title }}"
                                        class="img-fluid rounded"
                                    >

                                    <p class="text-white mt-3 mb-0">
                                        {{ $gallery->description }}
                                    </p>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>

            @empty

                <div class="col-12">
                    <div class="text-center bg-white rounded p-5 shadow-sm">
                        <h5 class="fw-bold">Belum Ada Foto Galeri</h5>
                        <p class="text-muted mb-0">
                            Dokumentasi hasil percetakan akan ditampilkan di sini.
                        </p>
                    </div>
                </div>

            @endforelse

        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $galleries->links() }}
        </div>

    </div>
</section>

@endsection
