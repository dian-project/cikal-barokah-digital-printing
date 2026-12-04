
@extends('layouts.public')

@section('title', 'Artikel & Berita - Cikal Barokah')

@push('styles')
<style>
    .article-card {
        border: none;
        border-radius: 10px;
        overflow: hidden;
        transition: 0.3s;
    }

    .article-card:hover {
        transform: translateY(-5px);
    }

    .article-card img {
        width: 100%;
        height: 220px;
        object-fit: cover;
    }

    .article-title {
        color: #171717;
        text-decoration: none;
    }

    .article-title:hover {
        color: #d6a900;
    }
</style>
@endpush

@section('content')

<section class="py-5">
    <div class="container">

        <div class="mb-5">
            <h1 class="fw-bold">Artikel & Berita</h1>
            <p class="text-muted">
                Informasi, berita, dan berbagai kegiatan
                Cikal Barokah Digital Printing.
            </p>
        </div>

        <div class="row">

            @forelse ($articles as $article)

                <div class="col-md-4 mb-4">

                    <div class="card article-card shadow-sm h-100">

                        @if ($article->image)
                            <img src="{{ asset('storage/' . $article->image) }}"
                                 alt="{{ $article->title }}">
                        @endif

                        <div class="card-body">

                            @if ($article->published_at)
                                <small class="text-muted">
                                    {{ $article->published_at->format('d M Y') }}
                                </small>
                            @endif

                            <h5 class="fw-bold mt-2">
                                <a href="{{ route('articles.show', $article->slug) }}"
                                   class="article-title">
                                    {{ $article->title }}
                                </a>
                            </h5>

                            <p>
                                {{ \Illuminate\Support\Str::limit(strip_tags($article->content), 120) }}
                            </p>

                            <a href="{{ route('articles.show', $article->slug) }}"
                               class="btn btn-kuning">
                                Baca Selengkapnya
                            </a>

                        </div>
                    </div>

                </div>

            @empty

                <div class="col-12">
                    <div class="alert alert-light">
                        Belum ada artikel yang diterbitkan.
                    </div>
                </div>

            @endforelse

        </div>

        <div class="mt-4">
            {{ $articles->links('pagination::bootstrap-5') }}
        </div>

    </div>
</section>

@endsection
