@extends('layouts.store')
@section('title', 'Beranda')
@section('content')

<section class="hero p-4 p-md-5 mb-5">
    <div class="row align-items-center">
        <div class="col-md-7">
            <span class="chip mb-3">Papan Bunga Custom &bull; Rokan Hilir</span>
            <h1>Papan bunga cantik untuk setiap momen berharga</h1>
            <p class="lead">Pilih model dari katalog atau pesan desain sesuai keinginan Anda. Pantau perkembangan pembuatan dan terima foto dokumentasi pemasangan.</p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('store.katalog') }}" class="btn btn-ff-amber btn-lg">Lihat Katalog</a>
                <a href="{{ route('pesanan.create') }}" class="btn btn-outline-light btn-lg">Pesan Custom</a>
            </div>
        </div>
        <div class="col-md-5 text-center mt-4 mt-md-0">
            <img src="{{ asset('img/hero-papan.svg') }}" alt="Papan bunga" class="hero-img img-fluid">
        </div>
    </div>
</section>

<section class="mb-5">
    <h3 class="mb-3">Cari Berdasarkan Kebutuhan Acara</h3>
    <div class="row g-3">
        @foreach ($kategori as $k)
        <div class="col-6 col-md-4 col-lg-2">
            <a href="{{ route('store.katalog', ['kategori' => $k->slug]) }}" class="card kartu-kategori shadow-sm">
                <i class="bi bi-flower2"></i>
                <div class="fw-semibold mt-2">{{ $k->nama }}</div>
                <small class="text-tan">{{ $k->produk_count }} model</small>
            </a>
        </div>
        @endforeach
    </div>
</section>

<section class="mb-5">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h3 class="mb-0">Model Terbaru</h3>
        <a href="{{ route('store.katalog') }}">Lihat semua <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
        @foreach ($unggulan as $produk)
        <div class="col-6 col-lg-3">@include('store._kartu', ['produk' => $produk])</div>
        @endforeach
    </div>
</section>

<section class="mb-5">
    <h3 class="mb-3">Cara Memesan</h3>
    <div class="row g-3 text-center">
        @foreach ([
        ['bi-search', '1. Pilih Model', 'Telusuri katalog & galeri, atau tentukan desain custom.'],
        ['bi-card-checklist', '2. Isi Formulir', 'Lengkapi detail, ucapan, dan data penerima.'],
        ['bi-patch-check', '3. Konfirmasi Admin', 'Admin memastikan model, detail, dan total biaya.'],
        ['bi-credit-card', '4. Bayar DP / Penuh', 'Unggah bukti pembayaran, admin memverifikasi.'],
        ['bi-scissors', '5. Pantau Proses', 'Lihat status pembuatan & tanya admin kapan saja.'],
        ['bi-camera', '6. Foto Dokumentasi', 'Terima bukti pemasangan melalui WhatsApp.'],
        ] as [$ikon, $judul, $teks])
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card h-100 shadow-sm p-3">
                <i class="bi {{ $ikon }} fs-2 text-tan"></i>
                <div class="fw-semibold mt-2">{{ $judul }}</div>
                <small class="text-tan">{{ $teks }}</small>
            </div>
        </div>
        @endforeach
    </div>
</section>

@if ($galeri->count())
<section>
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h3 class="mb-0">Galeri Terbaru</h3>
        <a href="{{ route('store.galeri') }}">Buka galeri <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-3">
        @foreach ($galeri as $f)
        <div class="col-6 col-md-4 col-lg-2">
            <div class="galeri-item shadow-sm">
                <img src="{{ $f->url }}" alt="{{ $f->produk->nama }}" class="zoomable" loading="lazy">
                <div class="label">{{ $f->produk->nama }}</div>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endif

@endsection