
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $article->title }} - Cikal Barokah Digital Printing</title>

    <link rel="stylesheet"
          href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">

    <style>
        body {
            background: #f4f4f4;
            color: #171717;
        }

        .navbar, footer {
            background: #171717;
        }

        .navbar-brand {
            color: #F5C400 !important;
            font-weight: bold;
        }

        .nav-link {
            color: white !important;
        }

        .article-container {
            max-width: 850px;
            margin: 50px auto;
        }

        .article-image {
            width: 100%;
            max-height: 450px;
            object-fit: cover;
            border-radius: 10px;
        }

        .article-content {
            line-height: 1.9;
            white-space: pre-line;
        }

        footer {
            color: white;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                CIKAL BAROKAH
            </a>

            <a href="{{ route('home') }}#artikel"
               class="btn btn-outline-warning">
                Kembali ke Beranda
            </a>
        </div>
    </nav>

    <main class="container">
        <article class="article-container bg-white shadow-sm p-4 rounded">

            <h1 class="fw-bold mb-3">
                {{ $article->title }}
            </h1>

            @if ($article->published_at)
                <p class="text-muted">
                    {{ $article->published_at->format('d F Y') }}
                </p>
            @endif

            @if ($article->image)
                <img
                    src="{{ asset('storage/' . $article->image) }}"
                    alt="{{ $article->title }}"
                    class="article-image mb-4">
            @endif

            <div class="article-content">
                {{ $article->content }}
            </div>

        </article>
    </main>

    <footer class="py-4 text-center">
        <p class="mb-0">
            &copy; 2026 Cikal Barokah Digital Printing.
            All Rights Reserved.
        </p>
    </footer>

    <script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>
