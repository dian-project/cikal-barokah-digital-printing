
@extends('admin.layouts.app')

@section('title', 'Data Galeri - Cikal Barokah')
@section('page-heading', 'Galeri')

@section('content')

<div class="card border-0 shadow-sm">

    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1">Data Galeri</h5>
                <p class="text-muted mb-0">
                    Kelola dokumentasi hasil percetakan Cikal Barokah.
                </p>
            </div>

            <a href="{{ route('admin.galleries.create') }}"
               class="btn btn-warning fw-semibold">
                + Tambah Galeri
            </a>
        </div>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th width="60">No</th>
                        <th width="120">Foto</th>
                        <th>Nama Galeri</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th width="160" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($galleries as $gallery)

                    <tr>
                        <td>
                            {{ $loop->iteration + ($galleries->currentPage() - 1) * $galleries->perPage() }}
                        </td>

                        <td class="text-center">
                            @if($gallery->image)

                                <img src="{{ asset('storage/' . $gallery->image) }}"
                                     alt="Foto {{ $gallery->title }}"
                                     width="90"
                                     height="65"
                                     style="object-fit: cover; border-radius: 6px;">

                            @else

                                <span class="badge text-bg-secondary">
                                    Tidak ada foto
                                </span>

                            @endif
                        </td>

                        <td class="fw-semibold">
                            {{ $gallery->title }}
                        </td>

                        <td>
                            {{ $gallery->category }}
                        </td>

                        <td>
                            {{ \Illuminate\Support\Str::limit(strip_tags($gallery->description), 100) }}
                        </td>

                        <td class="text-center">

                            <a href="{{ route('admin.galleries.edit', $gallery->id) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('admin.galleries.destroy', $gallery->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus foto galeri ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-danger">
                                    Hapus
                                </button>

                            </form>

                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada data galeri.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">
            {{ $galleries->links() }}
        </div>

    </div>

</div>

@endsection
