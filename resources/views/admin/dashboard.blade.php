@extends('layouts.admin.app')
@section('title', 'Dashboard')
@section('content')
@include('admin._judul', ['judul' => 'Dashboard Admin', 'sub' => 'Ringkasan pekerjaan yang perlu ditindaklanjuti hari ini.'])

<div class="row g-3 mb-4">
    @foreach ([
        ['Perlu dikonfirmasi', $ringkasan['perlu_konfirmasi'], 'bi-hourglass-split', route('admin.pesanan.index', ['status' => 'menunggu_konfirmasi'])],
        ['Bukti bayar diverifikasi', $ringkasan['verifikasi_bayar'], 'bi-cash-coin', route('admin.pembayaran.index')],
        ['Sedang dibuat', $ringkasan['diproses'], 'bi-scissors', route('admin.pesanan.index', ['status' => 'diproses'])],
        ['Dikirim / dipasang', $ringkasan['siap_kirim'], 'bi-truck', route('admin.pesanan.index', ['status' => 'dikirim'])],
        ['Minta foto dokumentasi', $ringkasan['minta_dokumentasi'], 'bi-camera', route('admin.pesanan.index', ['status' => 'dikirim'])],
        ['Total pelanggan', $ringkasan['pelanggan'], 'bi-people', route('admin.pelanggan.index')],
    ] as [$label, $angka, $ikon, $url])
        <div class="col-6 col-xl-2">
            <a href="{{ $url }}" class="card border-0 shadow stat-card text-decoration-none h-100">
                <div class="card-body">
                    <div class="stat-ikon mb-2"><i class="bi {{ $ikon }}"></i></div>
                    <div class="h3 mb-0">{{ $angka }}</div>
                    <div class="small text-gray-600">{{ $label }}</div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<div class="row">
    <div class="col-xl-8 mb-4">
        <div class="card border-0 shadow">
            <div class="card-header d-flex justify-content-between"><strong>Pesanan Terbaru</strong><a href="{{ route('admin.pesanan.index') }}">Semua</a></div>
            <div class="table-responsive">
                <table class="table table-centered mb-0">
                    <thead><tr><th>Kode</th><th>Pelanggan</th><th>Status</th><th>Pembayaran</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($terbaru as $p)
                        <tr>
                            <td>{{ $p->kode }}</td>
                            <td>{{ $p->user->name }}</td>
                            <td><span class="badge bg-{{ $p->status_badge }}">{{ $p->status_label }}</span></td>
                            <td><span class="badge bg-{{ $p->status_pembayaran[1] }}">{{ $p->status_pembayaran[0] }}</span></td>
                            <td><a href="{{ route('admin.pesanan.show', $p) }}" class="btn btn-sm btn-primary">Buka</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">Belum ada pesanan.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-4 mb-4">
        <div class="card border-0 shadow">
            <div class="card-header"><strong>Jadwal Acara Terdekat</strong></div>
            <ul class="list-group list-group-flush">
                @forelse ($jadwal as $p)
                    <li class="list-group-item">
                        <a href="{{ route('admin.pesanan.show', $p) }}" class="fw-bold">{{ $p->tanggal_acara->translatedFormat('d M Y') }} {{ $p->jam_kirim }}</a>
                        <div class="small">{{ $p->nama_penerima }} &bull; {{ $p->user->name }}</div>
                        <span class="badge bg-{{ $p->status_badge }}">{{ $p->status_label }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted text-center">Tidak ada jadwal.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
