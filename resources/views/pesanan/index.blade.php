@extends('layouts.store')
@section('title', 'Pesanan Saya')
@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h2 class="mb-0">Riwayat Pesanan</h2>
        <p class="text-tan mb-0">Semua pesanan Anda beserta status terkininya.</p>
    </div>
    <a href="{{ route('pesanan.create') }}" class="btn btn-ff-amber"><i class="bi bi-plus-circle"></i> Pesan Baru</a>
</div>

<div class="mb-3 d-flex flex-wrap gap-2">
    <a href="{{ route('pesanan.index') }}" class="chip text-decoration-none {{ request('status') ? '' : 'fw-bold' }}">Semua</a>
    @foreach (\App\Models\Pesanan::STATUS as $kode => $info)
        <a href="{{ route('pesanan.index', ['status' => $kode]) }}"
            class="chip chip-kategori text-decoration-none {{ request('status') === $kode ? 'fw-bold border border-dark' : '' }}">{{ $info[0] }}</a>
    @endforeach
</div>

@forelse ($pesanan as $p)
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <div class="row align-items-center g-3">
                <div class="col-md-5">
                    <div class="small text-tan">{{ $p->kode }} &bull; {{ $p->created_at->translatedFormat('d M Y') }}</div>
                    <h5 class="mb-1">{{ $p->nama_produk }}</h5>
                    <div class="small">{{ $p->jenis }} &bull; {{ $p->ukuran }}</div>
                    <div class="small text-tan">Acara: {{ $p->tanggal_acara->translatedFormat('d M Y') }} &bull; {{ $p->nama_penerima }}</div>
                </div>
                <div class="col-md-3">
                    <span class="badge bg-{{ $p->status_badge }} {{ in_array($p->status_badge, ['warning', 'info']) ? 'text-dark' : '' }}"><i class="bi {{ $p->status_ikon }}"></i> {{ $p->status_label }}</span>
                    <div class="mt-1"><span class="badge bg-{{ $p->status_pembayaran[1] }} {{ in_array($p->status_pembayaran[1], ['warning', 'info']) ? 'text-dark' : '' }}">{{ $p->status_pembayaran[0] }}</span></div>
                </div>
                <div class="col-md-2">
                    <div class="small text-tan">Total</div>
                    <div class="harga">{{ $p->total ? \App\Support\Util::rupiah($p->total) : 'Menunggu admin' }}</div>
                </div>
                <div class="col-md-2 text-md-end">
                    <a href="{{ route('pesanan.show', $p) }}" class="btn btn-outline-primary btn-sm">Detail</a>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="card shadow-sm p-5 text-center">
        <i class="bi bi-bag fs-1 text-tan"></i>
        <h5 class="mt-2">Belum ada pesanan</h5>
        <p class="text-tan">Mulai dari katalog atau pesan desain custom sesuai keinginan Anda.</p>
        <div><a href="{{ route('store.katalog') }}" class="btn btn-ff-amber">Lihat Katalog</a></div>
    </div>
@endforelse

<div class="d-flex justify-content-center">{{ $pesanan->links() }}</div>
@endsection
