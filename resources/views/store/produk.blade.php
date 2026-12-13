@extends('layouts.store')
@section('title', $produk->nama)
@section('content')

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('store.katalog') }}">Katalog</a></li>
        <li class="breadcrumb-item"><a href="{{ route('store.katalog', ['kategori' => $produk->kategori->slug]) }}">{{ $produk->kategori->nama }}</a></li>
        <li class="breadcrumb-item active">{{ $produk->nama }}</li>
    </ol>
</nav>

@php
    $semuaFoto = $produk->fotos->isNotEmpty() ? $produk->fotos->pluck('url') : collect([$produk->foto_url]);
@endphp

<div class="row g-4">
    <div class="col-lg-6">
        <img src="{{ $semuaFoto->first() }}" id="fotoUtama" class="detail-utama shadow-sm zoomable" alt="{{ $produk->nama }}">
        @if ($semuaFoto->count() > 1)
            <div class="d-flex flex-wrap gap-2 mt-3">
                @foreach ($semuaFoto as $i => $url)
                    <img src="{{ $url }}" class="thumb {{ $i === 0 ? 'aktif' : '' }}" alt="Foto {{ $i + 1 }}" onclick="gantiFoto(this)">
                @endforeach
            </div>
        @endif
    </div>

    <div class="col-lg-6">
        <span class="chip chip-kategori kat-{{ $produk->kategori->slug }}">{{ $produk->kategori->nama }}</span>
        <h2 class="mt-2">{{ $produk->nama }}</h2>
        <div class="harga fs-3 mb-3">@rupiah($produk->harga)</div>

        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <table class="table table-borderless tabel-info mb-0">
                    <tr><th>Jenis</th><td>{{ $produk->jenis }}</td></tr>
                    <tr><th>Desain</th><td>{{ $produk->desain }}</td></tr>
                    <tr><th>Ukuran</th><td>{{ $produk->ukuran }}</td></tr>
                    <tr><th>Kebutuhan Acara</th><td>{{ $produk->kategori->nama }}</td></tr>
                    <tr><th>Harga</th><td>@rupiah($produk->harga) <small class="text-tan">(harga final dikonfirmasi admin)</small></td></tr>
                </table>
            </div>
        </div>

        @if ($produk->deskripsi)
            <p>{{ $produk->deskripsi }}</p>
        @endif

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('pesanan.create', ['produk' => $produk->id]) }}" class="btn btn-ff-amber btn-lg"><i class="bi bi-bag-plus"></i> Pesan Model Ini</a>
            <a target="_blank" rel="noopener" class="btn btn-outline-primary btn-lg"
                href="https://wa.me/{{ config('farzana.whatsapp') }}?text={{ rawurlencode('Halo Farzana Florist, saya tertarik dengan '.$produk->nama.'.') }}">
                <i class="bi bi-whatsapp"></i> Tanya Admin
            </a>
        </div>
    </div>
</div>

@if ($terkait->count())
    <h4 class="mt-5 mb-3">Model Serupa</h4>
    <div class="row g-4">
        @foreach ($terkait as $p)
            <div class="col-6 col-lg-3">@include('store._kartu', ['produk' => $p->setRelation('kategori', $produk->kategori)])</div>
        @endforeach
    </div>
@endif

@push('scripts')
<script>
    function gantiFoto(el) {
        document.getElementById('fotoUtama').src = el.src;
        document.querySelectorAll('.thumb').forEach(function (t) { t.classList.remove('aktif'); });
        el.classList.add('aktif');
    }
</script>
@endpush
@endsection
