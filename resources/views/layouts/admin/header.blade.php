@php
    $uHeader = auth()->user();
    $notifHeader = $uHeader->notifikasi()->latest()->take(5)->get();
    $jumlahBaru = $uHeader->jumlahNotifikasiBaru();
@endphp
<nav class="navbar navbar-top navbar-expand navbar-dashboard navbar-dark ps-0 pe-2 pb-0">
    <div class="container-fluid px-0">
        <div class="d-flex justify-content-between w-100" id="navbarSupportedContent">
            <div class="d-flex align-items-center">
                @if (! $uHeader->isOwner())
                    <form class="navbar-search form-inline" action="{{ route('admin.pesanan.index') }}" method="GET">
                        <div class="input-group input-group-merge search-bar">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" name="q" placeholder="Cari kode / nama pesanan"
                                aria-label="Cari pesanan" value="{{ request('q') }}">
                        </div>
                    </form>
                @else
                    <span class="fw-bold text-gray-700">Laporan &amp; Perkembangan Usaha</span>
                @endif
            </div>

            <ul class="navbar-nav align-items-center">
                {{-- Notifikasi (F-06) --}}
                <li class="nav-item dropdown">
                    <a class="nav-link text-dark position-relative dropdown-toggle" href="#" role="button"
                        data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                        <i class="bi bi-bell fs-5"></i>
                        @if ($jumlahBaru > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $jumlahBaru }}</span>
                        @endif
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end mt-2 py-0">
                        <div class="list-group list-group-flush">
                            <span class="text-center fw-bold border-bottom border-light py-3">Notifikasi</span>
                            @forelse ($notifHeader as $n)
                                <a href="{{ route('notifikasi.baca', $n) }}"
                                    class="list-group-item list-group-item-action border-bottom {{ $n->dibaca_at ? '' : 'notif-baru' }}">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h4 class="h6 mb-0 text-small">{{ $n->judul }}</h4>
                                        <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="font-small mt-1 mb-0">{{ \Illuminate\Support\Str::limit($n->isi, 70) }}</p>
                                </a>
                            @empty
                                <span class="list-group-item text-center text-muted">Belum ada notifikasi.</span>
                            @endforelse
                            <a href="{{ route('notifikasi.index') }}" class="dropdown-item text-center fw-bold rounded-bottom py-3">
                                Lihat semua
                            </a>
                        </div>
                    </div>
                </li>

                {{-- Akun --}}
                <li class="nav-item dropdown ms-lg-3">
                    <a class="nav-link dropdown-toggle pt-1 px-0" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <div class="media d-flex align-items-center">
                            <span class="avatar-inisial rounded-circle">{{ strtoupper(substr($uHeader->name, 0, 1)) }}</span>
                            <div class="media-body ms-2 text-dark align-items-center d-none d-lg-block">
                                <span class="mb-0 font-small fw-bold text-gray-900">{{ $uHeader->name }}</span>
                                <div class="small text-muted">{{ $uHeader->role_label }}</div>
                            </div>
                        </div>
                    </a>
                    <div class="dropdown-menu dashboard-dropdown dropdown-menu-end mt-2 py-1">
                        <a class="dropdown-item d-flex align-items-center" href="{{ route('profil.edit') }}">
                            <i class="bi bi-person me-2"></i> Profil Saya
                        </a>
                        <div role="separator" class="dropdown-divider my-1"></div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item d-flex align-items-center">
                                <i class="bi bi-box-arrow-right me-2 text-danger"></i> Keluar
                            </button>
                        </form>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>
