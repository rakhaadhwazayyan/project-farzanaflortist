<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#493B32">
    <title>@yield('title', 'Beranda') - Farzana Florist</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/favicon.svg') }}">

    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/farzana-fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/farzana-store.css') }}">
    <link rel="stylesheet" href="{{ asset('css/farzana-komponen.css') }}">
    <link rel="stylesheet" href="{{ asset('css/farzana-perbaikan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/farzana-tema.css') }}">
    @stack('styles')
</head>

<body>

    @php
    $pengguna = auth()->user();
    @endphp

    <nav class="navbar navbar-expand-lg navbar-dark navbar-ff sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('store.home') }}">
                <i class="bi bi-flower1 text-warning"></i> Farzana Florist
            </a>

            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('store.home') ? 'active' : '' }}" href="{{ route('store.home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('store.katalog', 'store.produk') ? 'active' : '' }}" href="{{ route('store.katalog') }}">Katalog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('store.galeri') ? 'active' : '' }}" href="{{ route('store.galeri') }}">Galeri</a>
                    </li>
                </ul>

                <ul class="navbar-nav align-items-lg-center gap-lg-1">
                    @auth
                    @if ($pengguna->isCustomer())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pesanan.index', 'pesanan.show') ? 'active' : '' }}" href="{{ route('pesanan.index') }}">
                            <i class="bi bi-bag-heart"></i> Pesanan Saya
                        </a>
                    </li>
                    @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Panel {{ $pengguna->role_label }}</a>
                    </li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link position-relative" href="{{ route('notifikasi.index') }}" title="Notifikasi">
                            <i class="bi bi-bell"></i>
                            @if ($pengguna->jumlahNotifikasiBaru() > 0)
                            <span class="badge rounded-pill bg-warning text-dark position-absolute top-0 start-100 translate-middle">{{ $pengguna->jumlahNotifikasiBaru() }}</span>
                            @endif
                        </a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> {{ \Illuminate\Support\Str::limit($pengguna->name, 14) }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profil.edit') }}"><i class="bi bi-person"></i> Profil Saya</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </li>

                    @if ($pengguna->isCustomer())
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-ff-amber" href="{{ route('pesanan.create') }}"><i class="bi bi-plus-circle"></i> Pesan Custom</a>
                    </li>
                    @endif
                    @else
                    <li class="nav-item">
                        <a class="btn btn-outline-light" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right"></i> Masuk</a>
                    </li>
                    <li class="nav-item ms-lg-1 mt-2 mt-lg-0">
                        <a class="btn btn-ff-amber btn-sm" href="{{ route('register') }}">Daftar</a>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @include('layouts._alert')
        @yield('content')
    </main>

    <footer class="footer-ff mt-5">
        <div class="container py-4">
            <div class="row gy-3">
                <div class="col-md-5">
                    <h5 class="brand-font"><i class="bi bi-flower1 text-warning"></i> Farzana Florist</h5>
                    <p class="mb-0 small">{{ config('farzana.tagline') }}.<br>{{ config('farzana.alamat') }}</p>
                </div>
                <div class="col-md-3">
                    <h6>Menu</h6>
                    <ul class="list-unstyled small mb-0">
                        <li><a href="{{ route('store.katalog') }}">Katalog Papan Bunga</a></li>
                        <li><a href="{{ route('store.galeri') }}">Galeri Foto</a></li>
                        <li><a href="{{ route('pesanan.create') }}">Pesan Papan Bunga Custom</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6>Hubungi Kami</h6>
                    <a class="btn btn-ff-amber btn-sm" target="_blank" rel="noopener"
                        href="https://wa.me/{{ config('farzana.whatsapp') }}?text={{ rawurlencode('Halo Farzana Florist, saya ingin bertanya tentang papan bunga.') }}">
                        <i class="bi bi-whatsapp"></i> Chat WhatsApp
                    </a>
                    <ul class="list-unstyled small mt-3 mb-0">
                        <li><i class="bi bi-clock"></i> {{ config('farzana.jam_operasional') }}</li>
                        <li><i class="bi bi-geo-alt"></i> {{ config('farzana.alamat') }}</li>
                        @if (config('farzana.instagram'))
                        <li><a href="{{ config('farzana.instagram') }}" target="_blank" rel="noopener"><i class="bi bi-instagram"></i> Instagram</a></li>
                        @endif
                    </ul>
                </div>
            </div>
            <hr class="border-secondary">
            <div class="small text-center">&copy; {{ date('Y') }} Farzana Florist. Seluruh hak cipta dilindungi.</div>
        </div>
    </footer>

    <a class="wa-float" target="_blank" rel="noopener" title="Chat WhatsApp" href="https://wa.me/{{ config('farzana.whatsapp') }}"><i class="bi bi-whatsapp"></i></a>

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    @include('layouts._lightbox')
    <script>
        document.addEventListener('click', function(e) {
            var tombol = e.target.closest('[data-toggle-password]');
            if (!tombol) return;
            var input = document.getElementById(tombol.dataset.togglePassword);
            var tampil = input.type === 'password';
            input.type = tampil ? 'text' : 'password';
            tombol.querySelector('i').className = tampil ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    </script>
    @stack('scripts')
</body>

</html>
