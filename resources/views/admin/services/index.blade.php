
@extends('admin.layouts.app')

@section('title', 'Data Layanan - Cikal Barokah')
@section('page-heading', 'Layanan')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1">Data Layanan</h5>
                <p class="text-muted mb-0">
                    Kelola layanan Cikal Barokah Digital Printing.
                </p>
            </div>

            <a href="{{ route('admin.services.create') }}"
               class="btn btn-warning fw-semibold">
                + Tambah Layanan
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th width="60">No</th>
                        <th width="110">Gambar</th>
                        <th>Nama Layanan</th>
                        <th>Deskripsi</th>
                        <th width="120" class="text-center">Status</th>
                        <th width="160" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($services as $service)

                    <tr>
                        <td>
                            {{ $loop->iteration + ($services->currentPage() - 1) * $services->perPage() }}
                        </td>

                        <td>
                            @if($service->image)
                                <img src="{{ asset('storage/' . $service->image) }}"
                                     alt="{{ $service->name }}"
                                     width="80"
                                     height="55"
                                     class="rounded object-fit-cover">
                            @else
                                <span class="badge text-bg-secondary">
                                    Tidak ada
                                </span>
                            @endif
                        </td>

                        <td class="fw-semibold">
                            {{ $service->name }}
                        </td>

                        <td>
                            {{ Str::limit($service->description, 70) }}
                        </td>

                        <td class="text-center">
                            @if($service->is_active)
                                <span class="badge text-bg-success">
                                    Aktif
                                </span>
                            @else
                                <span class="badge text-bg-danger">
                                    Tidak Aktif
                                </span>
                            @endif
                        </td>

                        <td class="text-center">

                            <a href="{{ route('admin.services.edit', $service->id) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('admin.services.destroy', $service->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm btn-danger">
                                    Hapus
                                </button>

                            </form>

                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada data layanan.
                        </td>
                    </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $services->links() }}
        </div>

    </div>
</div>

@endsection
