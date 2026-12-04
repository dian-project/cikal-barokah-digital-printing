@extends('admin.layouts.app')

@section('title', 'Tambah Artikel - Cikal Barokah')
@section('page-heading', 'Tambah Artikel')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <div class="mb-4">
            <h5 class="fw-bold">Form Tambah Artikel</h5>
            <p class="text-muted mb-0">
                Masukkan informasi artikel atau berita terbaru.
            </p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan!</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.articles.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Judul Artikel</label>
                <input type="text"
                       name="title"
                       class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title') }}"
                       placeholder="Masukkan judul artikel">

                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Isi Artikel</label>
                <textarea name="content"
                          rows="7"
                          class="form-control @error('content') is-invalid @enderror"
                          placeholder="Tuliskan isi artikel...">{{ old('content') }}</textarea>

                @error('content')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Gambar Artikel</label>
                <input type="file"
                       name="image"
                       class="form-control @error('image') is-invalid @enderror"
                       accept="image/*">

                <div class="form-text">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </div>

                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Tanggal Publikasi</label>
                <input type="date"
                       name="published_at"
                       class="form-control @error('published_at') is-invalid @enderror"
                       value="{{ old('published_at') }}">

                @error('published_at')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning fw-semibold">
                    Simpan Artikel
                </button>

                <a href="{{ route('admin.articles.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>

    </div>
</div>

@endsection
