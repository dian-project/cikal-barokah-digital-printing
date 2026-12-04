
@extends('admin.layouts.app')

@section('title', 'Data Produk - Cikal Barokah')
@section('page-heading', 'Produk')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1">Data Produk</h5>
                <p class="text-muted mb-0">
                    Kelola produk Cikal Barokah Digital Printing.
                </p>
            </div>

            <a href="{{ route('admin.products.create') }}"
               class="btn btn-warning fw-semibold">
                + Tambah Produk
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th width="60">No</th>
                        <th width="110">Gambar</th>
                        <th>Nama Produk</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th width="160" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                {{ $loop->iteration + ($products->currentPage() - 1) * $products->perPage() }}
                            </td>

                            <td>
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         alt="{{ $product->name }}"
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
                                {{ $product->name }}
                            </td>

                            <td>
                                {{ Str::limit($product->description, 70) }}
                            </td>

                            <td>
                                {{ $product->price !== null
                                    ? 'Rp ' . number_format($product->price, 0, ',', '.')
                                    : '-' }}
                            </td>

                            <td class="text-center">
                                <a href="{{ route('admin.products.edit', $product->id) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.products.destroy', $product->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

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
                            <td colspan="6"
                                class="text-center text-muted py-4">
                                Belum ada data produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="mt-3">
            {{ $products->links() }}
        </div>

    </div>
</div>

@endsection
