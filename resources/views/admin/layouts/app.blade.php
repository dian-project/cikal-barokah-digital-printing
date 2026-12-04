
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Cikal Barokah')</title>

    <!-- Bootstrap Lokal -->
    <link rel="stylesheet"
          href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">

    <style>
        body {
            background-color: #f4f4f4;
            margin: 0;
            overflow: hidden;
        }

        /* Sidebar tetap di tempat */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 16.666667%;
            background-color: #171717;
            padding: 20px !important;
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar .nav-link {
            color: #ffffff;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 5px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #F5C400;
            color: #171717;
        }

        .brand-color {
            color: #F5C400;
        }

        /* Konten utama bisa di-scroll */
        .main-content {
            margin-left: 16.666667%;
            width: 83.333333%;
            height: 100vh;
            padding: 25px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        @media (min-width: 992px) {
            .sidebar {
                width: 16.666667%;
            }

            .main-content {
                margin-left: 16.666667%;
                width: 83.333333%;
            }
        }

        @media (max-width: 767.98px) {
            body {
                overflow: auto;
            }

            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
                width: 100%;
                height: auto;
                min-height: 100vh;
                overflow: visible;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">

    <div class="text-center mb-4">

    <img src="{{ asset('assets/images/logo.png') }}"
         alt="Logo Cikal Barokah"
         style="width: 110px; height: 110px; object-fit: contain; margin-bottom: 10px;">

    <h5 class="text-white fw-bold mb-1">
        CIKAL <span class="brand-color">BAROKAH</span>
    </h5>

    <small class="text-secondary">Admin Panel</small>

    </div>

    <hr class="text-secondary">

    <nav class="nav flex-column">

        <a href="{{ route('admin.dashboard') }}"
           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('admin.users.index') }}"
            class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            Manajemen Pengguna
        </a>
        
        <a href="{{ route('admin.articles.index') }}"
           class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
            Artikel & Berita
        </a>

        <a href="{{ route('admin.services.index') }}"
           class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
            Layanan
        </a>

        <a href="{{ route('admin.profile.edit') }}"
           class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
            Profil Usaha
        </a>

        <a href="{{ route('admin.products.index') }}"
           class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            Produk
        </a>

        <a href="{{ route('admin.galleries.index') }}"
            class="nav-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
            Galeri
        </a>

        <a href="{{ route('admin.reports.index') }}"
           class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
            Laporan PDF
        </a>

    </nav>

    <hr class="text-secondary">

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-outline-warning w-100">
            Logout
        </button>
    </form>

</div>

<!-- Konten Utama -->
<main class="main-content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">@yield('page-heading', 'Dashboard')</h4>
        <span class="badge text-bg-dark">Administrator</span>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')

    <footer class="mt-auto pt-4 pb-2 border-top text-center">
        <p class="text-muted mb-0">
            &copy; 2026
            <strong class="text-dark">Cikal Barokah Digital Printing</strong>.
            All Rights Reserved.
        </p>
    </footer>

</main>

<!-- Bootstrap JavaScript Lokal -->
<script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

@stack('scripts')

</body>
</html>
