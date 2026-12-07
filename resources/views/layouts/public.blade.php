
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Cikal Barokah Digital Printing')</title>
   <link rel="icon" type="image/png" href="{{ asset('assets/images/logo.png') }}">
   
    <link rel="stylesheet"
          href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background-color: #f4f4f4;
            color: #171717;
            font-family: Arial, sans-serif;
            padding-top: 75px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* NAVBAR */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 9999;
            background-color: #ffffff !important;
            padding: 12px 0;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.10);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #171717 !important;
            font-size: 19px;
            font-weight: 800;
            text-decoration: none;
        }

        .navbar-brand img {
            width: 45px;
            height: 45px;
            object-fit: contain;
        }

        .navbar .nav-link {
            color: #171717 !important;
            font-size: 14px;
            font-weight: 600;
            padding: 10px 12px !important;
            transition: 0.3s;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link.active {
            color: #d6a900 !important;
        }

        .navbar-toggler {
            border: 1px solid #171717;
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        /* MENU AKUN HAMBURGER */
        .account-menu-button {
            width: 42px;
            height: 42px;
            background: #ffffff;
            border: 1px solid #dddddd;
            border-radius: 7px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            transition: 0.3s;
        }

        .account-menu-button:hover {
            background: #F5C400;
            border-color: #F5C400;
        }

        .account-menu-button span {
            display: block;
            width: 21px;
            height: 2px;
            background: #171717;
            border-radius: 5px;
        }

        .account-menu-button:focus {
            outline: none;
            box-shadow: none;
        }

        .dropdown-menu .dropdown-item {
            font-size: 14px;
            font-weight: 600;
        }

        .dropdown-menu .dropdown-item:hover {
            background: #F5C400;
            color: #171717;
        }

        /* KONTEN */
        main {
            flex: 1;
        }

        .section-title {
            font-weight: bold;
            border-left: 5px solid #F5C400;
            padding-left: 12px;
        }

        .btn-kuning {
            background-color: #F5C400;
            color: #171717;
            font-weight: bold;
            border: none;
        }

        .btn-kuning:hover {
            background-color: #d9ad00;
            color: #171717;
        }

        /* FOOTER */
        footer {
            background-color: #171717;
            color: #ffffff;
            margin-top: auto;
        }

        footer h5 {
            color: #F5C400;
            font-weight: bold;
        }

        footer a {
            color: #ffffff;
            text-decoration: none;
        }

        footer a:hover {
            color: #F5C400;
        }

        @media (max-width: 991px) {
            .navbar .navbar-collapse {
                background-color: #ffffff;
                padding: 10px 0;
            }

            .navbar .nav-link {
                padding: 10px 15px !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
    <div class="container">

        <a class="navbar-brand" href="{{ route('home') }}">
            <img src="{{ asset('assets/images/logo.png') }}"
                 alt="Logo Cikal Barokah">
            <span>Cikal Barokah</span>
        </a>

        <!-- Tombol navigasi mobile -->
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ route('home') }}">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('catalog.services') ? 'active' : '' }}"
                       href="{{ route('catalog.services') }}">Layanan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('catalog.products') ? 'active' : '' }}"
                       href="{{ route('catalog.products') }}">Produk</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('artikel*') ? 'active' : '' }}"
                       href="{{ route('articles.index') }}">Artikel</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('galleries.public.index') ? 'active' : '' }}"
                       href="{{ route('galleries.public.index') }}">Galeri</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('company.about') ? 'active' : '' }}"
                       href="{{ route('company.about') }}">Tentang</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('company.contact') ? 'active' : '' }}"
                       href="{{ route('company.contact') }}">Kontak</a>
                </li>

            </ul>
        </div>

        <!-- MENU LOGIN ADMIN DAN USER -->
        <div class="dropdown ms-lg-3 ms-2">
            <button class="account-menu-button"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                    aria-label="Menu akun">

                <span></span>
                <span></span>
                <span></span>

            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3">

                <li>
                    <a class="dropdown-item py-2"
                       href="{{ route('login') }}">
                        Login Admin
                    </a>
                </li>

                <li>
                    <a class="dropdown-item py-2"
                       href="{{ route('user.login') }}">
                        Login User
                    </a>
                </li>

            </ul>
        </div>

    </div>
</nav>

<!-- KONTEN SETIAP HALAMAN -->
<main>
    @yield('content')
</main>

<!-- FOOTER -->
<footer class="py-4">
    <div class="container">

        <div class="row gy-4">

            <div class="col-md-6">
                <h5>Cikal Barokah Digital Printing</h5>

                <p class="mb-2">
                    Melayani berbagai kebutuhan percetakan
                    untuk individu, UMKM, dan perusahaan.
                </p>

                <p class="mb-0">
                    JL. Gumuruh - Sajir KM.10, Kp. Kadu Pocol,
                    Margamulya, Cileles, Lebak, Banten.
                </p>
            </div>

            <div class="col-md-6">
                <h5>Hubungi Kami</h5>

                <p class="mb-2">
                    email: cikalbarokahprinting@gmail.com |
                    www.cikalbarokah.com
                </p>

                <a href="https://wa.me/6282111036740"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn btn-kuning">
                    <strong>Hubungi via WhatsApp</strong>
                </a>
            </div>

        </div>

        <hr class="border-secondary mt-4">

        <div class="text-center">
            <small>
                &copy; 2026 Cikal Barokah Digital Printing.
                All Rights Reserved.
            </small>
        </div>

    </div>
</footer>

<script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

@stack('scripts')

</body>
</html>
