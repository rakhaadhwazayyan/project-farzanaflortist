@extends('layouts.store')
@section('title', 'Beranda')
@section('content')

<section class="hero p-4 p-md-5 mb-5">
    <div class="row align-items-center">
        <div class="col-md-6">
            <span class="chip mb-3">Papan Bunga Custom &bull; Rokan Hilir</span>
            <h1>Papan bunga cantik untuk setiap momen berharga</h1>
            <p class="lead">Pilih model dari katalog atau pesan desain sesuai keinginan Anda. Pantau perkembangan pembuatan dan terima foto dokumentasi pemasangan.</p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('store.katalog') }}" class="btn btn-ff-amber btn-lg">Lihat Katalog</a>
                <a href="{{ route('pesanan.create') }}" class="btn btn-outline-light btn-lg">Pesan Custom</a>
            </div>
        </div>
        <div class="col-md-6 mt-4 mt-md-0">
            <img src="{{ asset('img/hero.jpeg') }}" alt="Papan bunga Farzana Florist terpasang di lokasi acara" class="hero-foto">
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
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm p-4">
                <i class="bi {{ $ikon }} fs-1 text-tan"></i>
                <div class="fw-semibold fs-5 mt-2">{{ $judul }}</div>
                <p class="text-tan mb-0">{{ $teks }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>

<section class="mb-5">
    <h3 class="mb-3">Kenapa Memilih Farzana Florist</h3>
    <div class="row g-3">
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card h-100 shadow-sm p-3">
                <i class="bi bi-clock-history fs-2 text-tan"></i>
                <div class="fw-semibold mt-2">Waktu Pengerjaan</div>
                <p class="text-tan mb-0">{{ config('farzana.estimasi') }}</p>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card h-100 shadow-sm p-3">
                <i class="bi bi-truck fs-2 text-tan"></i>
                <div class="fw-semibold mt-2">Area Pengantaran</div>
                <p class="text-tan mb-0">{{ config('farzana.area_antar') }}</p>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card h-100 shadow-sm p-3">
                <i class="bi bi-calendar-check fs-2 text-tan"></i>
                <div class="fw-semibold mt-2">Jam Operasional</div>
                <p class="text-tan mb-0">{{ config('farzana.jam_operasional') }}</p>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card h-100 shadow-sm p-3">
                <i class="bi bi-geo-alt fs-2 text-tan"></i>
                <div class="fw-semibold mt-2">Alamat</div>
                <p class="text-tan mb-0">
                    {{ config('farzana.alamat') }}
                    @if (config('farzana.maps'))
                    <br><a href="{{ config('farzana.maps') }}" target="_blank" rel="noopener">Lihat di peta</a>
                    @endif
                </p>
            </div>
        </div>
    </div>
</section>

<section class="mb-5">
    <h3 class="mb-3">Pertanyaan yang Sering Diajukan</h3>
    <div class="accordion" id="faq">
        @foreach ([
        ['Bagaimana cara pembayarannya?', 'Setelah pesanan dikonfirmasi admin, Anda dapat membayar DP '.config('farzana.dp_persen').'% atau langsung lunas, lalu mengunggah bukti transfer di halaman pesanan. Sisa pembayaran dilunasi lewat menu yang sama.'],
        ['Bisakah desain diubah setelah memesan?', 'Detail pesanan dapat Anda ubah sendiri selama statusnya masih Menunggu Konfirmasi. Setelah dikonfirmasi, hubungi admin lewat kolom pesan di halaman pesanan.'],
        ['Bagaimana jika ingin membatalkan pesanan?', 'Pesanan yang belum dikonfirmasi dapat dihapus sendiri. Setelah dikonfirmasi, hubungi admin. [ISI KETENTUAN PENGEMBALIAN DP SESUAI KEBIJAKAN ANDA.]'],
        ['Berapa lama pengerjaannya?', config('farzana.estimasi')],
        ['Apakah ada bukti papan sudah terpasang?', 'Ada. Setelah papan dipasang, tekan Minta Foto Dokumentasi di halaman pesanan, lalu admin mengirim fotonya lewat WhatsApp.'],
        ] as [$tanya, $jawab])
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button"
                    data-bs-toggle="collapse" data-bs-target="#faq{{ $loop->index }}">{{ $tanya }}</button>
            </h2>
            <div id="faq{{ $loop->index }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" data-bs-parent="#faq">
                <div class="accordion-body">{{ $jawab }}</div>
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