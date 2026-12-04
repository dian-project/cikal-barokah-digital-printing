
@extends('admin.layouts.app')

@section('title', 'Edit Layanan - Cikal Barokah')
@section('page-heading', 'Edit Layanan')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <div class="mb-4">
            <h5 class="fw-bold">Form Edit Layanan</h5>
            <p class="text-muted mb-0">
                Perbarui informasi layanan percetakan.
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

        <form action="{{ route('admin.services.update', $service->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Layanan</label>

                <input type="text"
                       name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $service->name) }}"
                       placeholder="Masukkan nama layanan">

                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi Layanan</label>

                <textarea name="description"
                          rows="5"
                          class="form-control @error('description') is-invalid @enderror"
                          placeholder="Jelaskan informasi layanan...">{{ old('description', $service->description) }}</textarea>

                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Gambar Saat Ini</label>

                @if($service->image)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $service->image) }}"
                             alt="{{ $service->name }}"
                             width="180"
                             class="rounded border">
                    </div>
                @else
                    <p class="text-muted">Belum ada gambar.</p>
                @endif

                <label class="form-label fw-semibold">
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
                <label class="form-label fw-semibold">Status Layanan</label>

                <select name="is_active" class="form-select">
                    <option value="1"
                        {{ old('is_active', (string) $service->is_active) === '1' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="0"
                        {{ old('is_active', (string) $service->is_active) === '0' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>
                </select>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning fw-semibold">
                    Perbarui Layanan
                </button>

                <a href="{{ route('admin.services.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>

    </div>
</div>

@endsection
