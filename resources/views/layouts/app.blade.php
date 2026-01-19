<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Photography Service') }}</title>

    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --hot-pink: #ff69b4;
            --deep-pink: #ff1493;
            --soft-pink: #fce4ec;
            --bg-pink: #fffafa;
        }

        body {
            background-color: var(--bg-pink);
            font-family: 'Nunito', sans-serif;
            color: #4a4a4a;
            overflow-x: hidden;
        }

        /* --- Navbar Styling --- */
        .navbar-photography {
            background-color: white !important;
            box-shadow: 0 4px 15px rgba(255, 105, 180, 0.1);
            border-bottom: 2px solid var(--soft-pink);
            padding: 12px 0;
        }

        .brand-text {
            font-weight: 800;
            background: linear-gradient(45deg, var(--hot-pink), var(--deep-pink));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 1px;
        }

        .nav-link-custom {
            font-weight: 600;
            color: #555 !important;
            transition: 0.3s;
            padding: 8px 16px !important;
            border-radius: 10px;
            margin: 0 2px;
        }

        .nav-link-custom:hover,
        .nav-link-custom.active {
            color: var(--deep-pink) !important;
            background-color: var(--soft-pink);
        }

        /* --- Buttons --- */
        .btn-pink {
            background: linear-gradient(45deg, var(--hot-pink), var(--deep-pink));
            color: white;
            border: none;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-pink:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 20, 147, 0.3);
            color: white;
        }

        /* --- Dropdown --- */
        .dropdown-menu-custom {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 10px;
            margin-top: 10px;
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-item {
            border-radius: 8px;
            padding: 10px 15px;
            font-weight: 600;
        }

        .dropdown-item:hover {
            background-color: var(--soft-pink);
            color: var(--deep-pink);
        }

        .text-pink {
            color: var(--hot-pink) !important;
        }

        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-md navbar-photography sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                <i class="fa-solid fa-camera-retro me-2 text-pink fs-3"></i>
                <span class="brand-text fs-4">PHOTOSERVICE</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom {{ Request::is('/') ? 'active' : '' }}"
                            href="{{ url('/') }}#beranda">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="{{ url('/') }}#pricing">Paket</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="{{ url('/') }}#gallery">Galeri</a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto align-items-center">
                    @guest
                        @if (Route::has('login'))
                            <li class="nav-item">
                                <a class="nav-link nav-link-custom" href="{{ route('login') }}">Masuk</a>
                            </li>
                        @endif
                        @if (Route::has('register'))
                            <li class="nav-item ms-lg-2">
                                <a class="btn btn-pink rounded-pill px-4 shadow-sm"
                                    href="{{ route('register') }}">Daftar</a>
                            </li>
                        @endif
                    @else
                        @if (Auth::user()->role == 'admin')
                            <li class="nav-item d-none d-lg-block me-2">
                                <a class="nav-link nav-link-custom {{ Request::is('home') ? 'active' : '' }}"
                                    href="{{ route('home') }}" title="Dashboard">
                                    <i class="fa-solid fa-chart-pie"></i>
                                </a>
                            </li>
                        @endif

                        <li class="nav-item dropdown">
                            <a id="navbarDropdown"
                                class="nav-link dropdown-toggle nav-link-custom d-flex align-items-center" href="#"
                                role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2"
                                    style="width: 32px; height: 32px; border: 1px solid var(--soft-pink);">
                                    <i class="fa-solid fa-user text-pink" style="font-size: 14px;"></i>
                                </div>
                                <span class="fw-bold">{{ Auth::user()->name }}</span>
                            </a>

                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom">
                                @if (Auth::user()->role == 'admin')
                                    <li class="px-3 py-2 text-center">
                                        <span class="badge bg-soft-pink text-pink w-100 p-2">Administrator</span>
                                    </li>
                                    <li><a class="dropdown-item" href="{{ route('home') }}"><i
                                                class="fa-solid fa-gauge-high me-2 opacity-50"></i> Dashboard</a></li>
                                    <li><a class="dropdown-item" href="{{ route('gallery.index') }}"><i
                                                class="fa-solid fa-images me-2 opacity-50"></i> Kelola Galeri</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.bookings.index') }}"><i
                                                class="fa-solid fa-clipboard-list me-2 opacity-50"></i> Kelola Pesanan</a>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                @endif
                                <li>
                                    <a class="dropdown-item" href="{{ route('user.history') }}">
                                        <i class="fa-solid fa-clock-rotate-left me-2 opacity-50"></i> Riwayat Pesanan
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                                <li>
                                    <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fa-solid fa-right-from-bracket me-2"></i> Keluar
                                    </a>
                                </li>
                            </ul>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf
                            </form>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
