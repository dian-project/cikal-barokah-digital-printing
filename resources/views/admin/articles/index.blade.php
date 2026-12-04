
@extends('admin.layouts.app')

@section('title', 'Data Artikel - Cikal Barokah')
@section('page-heading', 'Artikel & Berita')

@section('content')

<div class="card border-0 shadow-sm">

    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1">Data Artikel & Berita</h5>
                <p class="text-muted mb-0">
                    Kelola artikel Cikal Barokah Digital Printing.
                </p>
            </div>

            <a href="{{ route('admin.articles.create') }}"
               class="btn btn-warning fw-semibold">
                + Tambah Artikel
            </a>
        </div>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th width="60">No</th>
                        <th width="120">Gambar</th>
                        <th>Judul Artikel</th>
                        <th>Deskripsi</th>
                        <th width="150">Tanggal Publikasi</th>
                        <th width="160" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($articles as $article)

                    <tr>
                        <td>
                            {{ $loop->iteration + ($articles->currentPage() - 1) * $articles->perPage() }}
                        </td>

                        <td class="text-center">
                            @if($article->image)

                                <img src="{{ str_starts_with($article->image, 'uploads/')
                                    ? asset($article->image)
                                    : asset('storage/' . $article->image) }}"
                                     alt="Gambar {{ $article->title }}"
                                     width="90"
                                     height="65"
                                     style="object-fit: cover; border-radius: 6px;">

                            @else

                                <span class="badge text-bg-secondary">
                                    Tidak ada gambar
                                </span>

                            @endif
                        </td>

                        <td class="fw-semibold">
                            {{ $article->title }}
                        </td>

                        <td>
                            {{ \Illuminate\Support\Str::limit(strip_tags($article->content), 100) }}
                        </td>

                        <td>
                            {{ $article->published_at
                                ? $article->published_at->format('d-m-Y')
                                : '-' }}
                        </td>

                        <td class="text-center">

                            <a href="{{ route('admin.articles.edit', $article->id) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('admin.articles.destroy', $article->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">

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
                            Belum ada data artikel.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">
            {{ $articles->links() }}
        </div>

    </div>

</div>

@endsection
