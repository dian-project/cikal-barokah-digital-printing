
@extends('admin.layouts.app')

@section('title', 'Edit Galeri - Cikal Barokah')
@section('page-heading', 'Edit Galeri')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <h5 class="fw-bold mb-4">Form Edit Galeri</h5>

        <form action="{{ route('admin.galleries.update', $gallery->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-bold">Nama Galeri</label>
                <input type="text"
                       name="title"
                       class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title', $gallery->title) }}">

                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Kategori</label>

                <select name="category"
                        class="form-select @error('category') is-invalid @enderror">

                    @foreach (['Banner & Spanduk', 'Sticker', 'Kaos Sablon', 'Undangan', 'Nota & Brosur', 'Lainnya'] as $category)
                        <option value="{{ $category }}"
                            {{ old('category', $gallery->category) == $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                    @endforeach

                </select>

                @error('category')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Deskripsi</label>

                <textarea name="description"
                          class="form-control"
                          rows="4">{{ old('description', $gallery->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Foto Saat Ini</label>
                <div>
                    <img src="{{ asset('storage/' . $gallery->image) }}"
                         alt="{{ $gallery->title }}"
                         width="150"
                         class="rounded mb-3">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Ganti Foto (Opsional)</label>

                <input type="file"
                       name="image"
                       class="form-control @error('image') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png,.webp">

                <small class="text-muted">
                    Kosongkan jika tidak ingin mengganti foto. Maksimal 2 MB.
                </small>

                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-warning fw-bold">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.galleries.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection
