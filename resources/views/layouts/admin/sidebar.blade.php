@php
    $u = auth()->user();

    if ($u->isOwner()) {
        $menu = [
            ['owner.laporan', 'owner.laporan*', 'bi-graph-up-arrow', 'Laporan Usaha', 0],
            ['admin.pesanan.index', 'admin.pesanan.*', 'bi-bag-heart', 'Data Pesanan', 0],
            ['owner.staf.index', 'owner.staf.*', 'bi-person-gear', 'Akun Pengelola', 0],
        ];
    } else {
        $menu = [
            ['dashboard', 'dashboard', 'bi-speedometer2', 'Dashboard', 0],
            ['admin.pesanan.index', 'admin.pesanan.*', 'bi-bag-heart', 'Pesanan', \App\Models\Pesanan::where('status', 'menunggu_konfirmasi')->count()],
            ['admin.pembayaran.index', 'admin.pembayaran.*', 'bi-cash-coin', 'Pembayaran', \App\Models\Pembayaran::where('status', 'menunggu')->count()],
            ['admin.produk.index', 'admin.produk.*', 'bi-flower2', 'Produk', 0],
            ['admin.kategori.index', 'admin.kategori.*', 'bi-tags', 'Kategori', 0],
            ['admin.pelanggan.index', 'admin.pelanggan.*', 'bi-people', 'Pelanggan', 0],
        ];
    }
@endphp

<nav class="navbar navbar-dark navbar-theme-primary px-4 col-12 d-lg-none">
    <a class="navbar-brand me-lg-5" href="{{ route('dashboard') }}">
        <i class="bi bi-flower1 me-1"></i> Farzana Florist
    </a>
    <div class="d-flex align-items-center">
        <button class="navbar-toggler d-lg-none collapsed" type="button" data-bs-toggle="collapse"
            data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
    </div>
</nav>

<nav id="sidebarMenu" class="sidebar d-lg-block bg-gray-800 text-white collapse" data-simplebar>
    <div class="sidebar-inner px-4 pt-3">
        <div class="user-card d-flex d-md-none align-items-center justify-content-between justify-content-md-center pb-4">
            <div class="d-flex align-items-center">
                <div class="d-block">
                    <h2 class="h5 mb-3">Hai, {{ $u->name }}</h2>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-secondary btn-sm d-inline-flex align-items-center">
                            <i class="bi bi-box-arrow-right me-1"></i> Keluar
                        </button>
                    </form>
                </div>
            </div>
            <div class="collapse-close d-md-none">
                <a href="#sidebarMenu" data-bs-toggle="collapse" data-bs-target="#sidebarMenu"
                    aria-controls="sidebarMenu" aria-expanded="true" aria-label="Toggle navigation">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </div>

        <ul class="nav flex-column pt-3 pt-md-0">
            <li class="nav-item d-none d-md-block mb-3">
                <a href="{{ route('dashboard') }}" class="nav-link d-flex align-items-center">
                    <span class="sidebar-icon"><i class="bi bi-flower1 fs-4 text-secondary"></i></span>
                    <span class="mt-1 ms-1 sidebar-text brand-text">Farzana Florist</span>
                </a>
                <div class="small text-gray-500 px-3">Panel {{ $u->role_label }}</div>
            </li>

            @foreach ($menu as [$rute, $pola, $ikon, $label, $badge])
                <li class="nav-item {{ request()->routeIs($pola) ? 'active' : '' }}">
                    <a href="{{ route($rute) }}" class="nav-link d-flex justify-content-between align-items-center">
                        <span>
                            <span class="sidebar-icon"><i class="bi {{ $ikon }} me-2"></i></span>
                            <span class="sidebar-text">{{ $label }}</span>
                        </span>
                        @if ($badge > 0)
                            <span class="badge badge-sm bg-secondary ms-1 text-gray-800">{{ $badge }}</span>
                        @endif
                    </a>
                </li>
            @endforeach

            <li role="separator" class="dropdown-divider mt-4 mb-3 border-gray-700"></li>

            <li class="nav-item {{ request()->routeIs('notifikasi.*') ? 'active' : '' }}">
                <a href="{{ route('notifikasi.index') }}" class="nav-link d-flex justify-content-between align-items-center">
                    <span>
                        <span class="sidebar-icon"><i class="bi bi-bell me-2"></i></span>
                        <span class="sidebar-text">Notifikasi</span>
                    </span>
                    @if ($u->jumlahNotifikasiBaru() > 0)
                        <span class="badge badge-sm bg-secondary ms-1 text-gray-800">{{ $u->jumlahNotifikasiBaru() }}</span>
                    @endif
                </a>
            </li>
            <li class="nav-item {{ request()->routeIs('profil.*') ? 'active' : '' }}">
                <a href="{{ route('profil.edit') }}" class="nav-link">
                    <span class="sidebar-icon"><i class="bi bi-person-circle me-2"></i></span>
                    <span class="sidebar-text">Profil Saya</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('store.home') }}" target="_blank" class="nav-link">
                    <span class="sidebar-icon"><i class="bi bi-shop me-2"></i></span>
                    <span class="sidebar-text">Lihat Toko</span>
                </a>
            </li>
        </ul>
    </div>
</nav>
