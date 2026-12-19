<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') - Tourism Hub</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/iconify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}">
    <style>
        body { font-family: 'Public Sans', sans-serif; }
        .thumb { height: 150px; display: flex; align-items: center; justify-content: center; }
        .thumb i { font-size: 3.5rem; }

        /* Logo: bukan link */
        .brand-logo { cursor: default; user-select: none; }

        /* Menu navbar */
        .nav-link-anim {
            color: #566a7f;
            transition: color .25s ease;
        }
        .nav-link-anim:hover,
        .nav-link-anim:focus-visible {
            color: var(--bs-primary, #696cff) !important;
        }
        .nav-link-anim.active {
            color: var(--bs-primary, #696cff) !important;
            font-weight: 600;
        }

        /* Garis bawah yang digerakkan JavaScript */
        .nav-indicator {
            position: absolute;
            height: 3px;
            border-radius: 3px;
            background: var(--bs-primary, #696cff);
            opacity: 0;
            pointer-events: none;
            transition: left .3s ease, top .3s ease, width .3s ease, opacity .2s ease;
        }
    </style>
    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
    <div class="container">
        {{-- Logo (tidak bisa diklik) --}}
        <span class="navbar-brand fw-bold text-primary brand-logo mb-0">
            <i class="bx bx-map-alt me-1"></i> Tourism Hub
        </span>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="publicNav">
            <ul class="navbar-nav me-auto position-relative" id="navMenu">
                <li class="nav-item">
                    <a class="nav-link nav-link-anim {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-anim {{ request()->routeIs('destinations.*') ? 'active' : '' }}" href="{{ route('destinations.index') }}">Objek Wisata</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-anim {{ request()->routeIs('events.*') ? 'active' : '' }}" href="{{ route('events.index') }}">Event Seni Budaya</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-anim {{ request()->routeIs('tenants.*') ? 'active' : '' }}" href="{{ route('tenants.index') }}">Tenant UMKM</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-anim {{ request()->routeIs('rentals.*') ? 'active' : '' }}" href="{{ route('rentals.index') }}">Sewa</a>
                </li>
                <span class="nav-indicator" id="navIndicator"></span>
            </ul>

            <div class="d-flex align-items-center gap-2">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">
                        <i class="bx bx-log-in me-1"></i> Masuk
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">
                        <i class="bx bx-user-plus me-1"></i> Daftar
                    </a>
                @else
                    <div class="dropdown">
                        <a class="btn btn-sm btn-outline-secondary dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bx bx-user-circle me-1"></i> {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @if (auth()->user()->role !== 'wisatawan')
                                <li>
                                    <a class="dropdown-item" href="{{ route(\App\Http\Controllers\AuthController::homeRoute(auth()->user()->role)) }}">
                                        <i class="bx bx-home me-2"></i> Dashboard
                                    </a>
                                </li>
                            @endif
                            @if (auth()->user()->role === 'wisatawan')
                                <li>
                                    <a class="dropdown-item" href="{{ route('rentals.mine') }}">
                                        <i class="bx bx-cycling me-2"></i> Sewa Saya
                                    </a>
                                </li>
                            @endif
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="bx bx-power-off me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</nav>

<main class="container py-4">
        @if (session('success'))
        <x-alert type="success">{{ session('success') }}</x-alert>
    @endif
    @if (session('error'))
        <x-alert type="danger">{{ session('error') }}</x-alert>
    @endif

    @yield('content')
</main>

<footer class="border-top bg-white py-4 mt-5">
    <div class="container text-center text-muted small">
        &copy; {{ date('Y') }} Tourism Hub &middot; Dinas Pariwisata Daerah
    </div>
</footer>

<script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
<script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
<script src="{{ asset('js/public-nav.js') }}"></script>
@stack('scripts')
</body>
</html>