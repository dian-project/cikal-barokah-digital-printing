
@extends('layouts.public')

@section('title', 'Kontak - Cikal Barokah Digital Printing')

@section('content')

<section class="py-5">
    <div class="container">

        <!-- JUDUL HALAMAN -->
        <div class="text-center mb-5">
            <h1 class="fw-bold">Hubungi Kami</h1>
            <p class="text-muted">
                Kami siap membantu kebutuhan percetakan Anda.
            </p>
        </div>

        <!-- INFORMASI KONTAK -->
        <div class="bg-white shadow-sm rounded p-4 p-md-5 text-center mx-auto"
             style="max-width: 850px;">

            @if ($profile && $profile->logo)
                <img src="{{ asset('storage/' . $profile->logo) }}"
                     alt="Logo Cikal Barokah"
                     style="max-width: 180px; max-height: 150px;"
                     class="mb-4">
            @endif
            
            <h3 class="fw-bold mb-4">
                {{ $profile->name ?? 'Cikal Barokah Digital Printing' }}
            </h3>

            <div class="mb-4">
                <div class="mb-2">
                    <strong>Alamat Usaha</strong>
                </div>
                <p class="text-muted mb-0">
                    {{ $profile->address ?? 'Alamat belum tersedia.' }}
                </p>
            </div>

            <hr>

            <div class="mb-4">
                <div class="mb-2">
                    <strong>Nomor WhatsApp</strong>
                </div>
                <p class="text-muted mb-0">
                    {{ $profile->phone ?? 'Nomor belum tersedia.' }}
                </p>
            </div>

            <hr>

            <div class="mb-4">
                <div class="mb-2">
                    <strong>Email</strong>
                </div>
                <p class="text-muted mb-0">
                    {{ $profile->email ?? 'Email belum tersedia.' }}
                </p>
            </div>

            @if ($profile && $profile->phone)
                @php
                    $waNumber = preg_replace('/[^0-9]/', '', $profile->phone);

                    if (str_starts_with($waNumber, '0')) {
                        $waNumber = '62' . substr($waNumber, 1);
                    }
                @endphp

                <a href="https://wa.me/{{ $waNumber }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn btn-warning fw-bold px-4 py-2">
                    Hubungi melalui WhatsApp
                </a>
            @endif

        </div>

    </div>
</section>

@endsection
