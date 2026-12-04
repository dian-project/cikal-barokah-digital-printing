
@extends('admin.layouts.app')

@section('title', 'Profil Usaha - Cikal Barokah')
@section('page-heading', 'Profil Usaha')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <h5 class="fw-bold mb-4">Edit Informasi Usaha</h5>

        <form action="{{ route('admin.profile.update') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Usaha</label>
                <input type="text"
                       name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $profile->name) }}">

                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi Usaha</label>
                <textarea name="description"
                          rows="4"
                          class="form-control @error('description') is-invalid @enderror">{{ old('description', $profile->description) }}</textarea>

                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Alamat Usaha</label>
                <textarea name="address"
                          rows="3"
                          class="form-control @error('address') is-invalid @enderror">{{ old('address', $profile->address) }}</textarea>

                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nomor WhatsApp</label>
                <input type="text"
                       name="phone"
                       class="form-control @error('phone') is-invalid @enderror"
                       value="{{ old('phone', $profile->phone) }}">

                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Email Usaha</label>
                <input type="email"
                       name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email', $profile->email) }}">

                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Logo Usaha Saat Ini</label>

                @if($profile->logo)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $profile->logo) }}"
                             alt="Logo Cikal Barokah"
                             width="150"
                             class="rounded border p-2">
                    </div>
                @else
                    <p class="text-muted">Belum ada logo usaha.</p>
                @endif
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Ganti Logo (Opsional)</label>
                <input type="file"
                       name="logo"
                       class="form-control @error('logo') is-invalid @enderror"
                       accept="image/png,image/jpeg,image/jpg,image/webp">

                @error('logo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <small class="text-muted">
                    Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                </small>
            </div>

            <button type="submit" class="btn btn-warning fw-semibold">
                Simpan Perubahan
            </button>

        </form>

    </div>
</div>

@endsection
