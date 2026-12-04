
@extends('layouts.public')

@section('title', 'Tentang Kami - Cikal Barokah Digital Printing')

@section('content')

<section class="py-5">
    <div class="container">

        <!-- JUDUL -->
        <div class="text-center mb-5">
            <h1 class="fw-bold">Tentang Kami</h1>
            <p class="text-muted">
                Mengenal Cikal Barokah Digital Printing lebih dekat.
            </p>
        </div>

        <!-- PROFIL PERUSAHAAN -->
        <div class="bg-white shadow-sm rounded p-4 p-md-5 text-center mx-auto"
             style="max-width: 850px;">

            @if ($profile && $profile->logo)
                <img src="{{ asset('storage/' . $profile->logo) }}"
                     alt="Logo Cikal Barokah"
                     style="max-width: 180px; max-height: 150px;"
                     class="mb-4">
            @endif
            
            <h2 class="fw-bold mb-4">
                {{ $profile->name ?? 'Cikal Barokah Digital Printing' }}
            </h2>

            <p class="text-muted" style="line-height: 1.9;">
                {{ $profile->description ?? 'Kami menyediakan berbagai kebutuhan percetakan berkualitas.' }}
            </p>

            <h5 class="fw-bold mt-4">Alamat Usaha</h5>

            <p class="text-muted mb-0">
                {{ $profile->address ?? 'Alamat belum tersedia.' }}
            </p>

        </div>

    </div>
</section>

@endsection
