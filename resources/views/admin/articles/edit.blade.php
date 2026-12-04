
@extends('admin.layouts.app')

@section('title', 'Edit Artikel - Cikal Barokah')
@section('page-heading', 'Edit Artikel')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <div class="mb-4">
            <h5 class="fw-bold">Form Edit Artikel</h5>
            <p class="text-muted mb-0">
                Perbarui informasi artikel atau berita.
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

        <form action="{{ route('admin.articles.update', $article->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Judul Artikel</label>
                <input type="text"
                       name="title"
                       class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title', $article->title) }}"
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
                          placeholder="Tuliskan isi artikel...">{{ old('content', $article->content) }}</textarea>

                @error('content')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Gambar Saat Ini</label>

                @if($article->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $article->image) }}"
                             alt="{{ $article->title }}"
                             width="180"
                             class="rounded border">
                    </div>
                @else
                    <p class="text-muted">Belum ada gambar.</p>
                @endif

                <label class="form-label fw-semibold mt-2">
                    Ganti Gambar (Opsional)
                </label>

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
                       value="{{ old('published_at', $article->published_at?->format('Y-m-d')) }}">

                @error('published_at')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning fw-semibold">
                    Perbarui Artikel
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
