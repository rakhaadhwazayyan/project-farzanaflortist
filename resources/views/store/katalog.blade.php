@extends('layouts.store')
@section('title', 'Katalog')
@section('content')

    <h2 class="mb-1">Katalog Papan Bunga</h2>
    <p class="text-tan">Temukan papan bunga berdasarkan kebutuhan acara, jenis, atau kata kunci.</p>

    <form method="GET" action="{{ route('store.katalog') }}" class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-2">
                <div class="col-lg-4">
                    <input type="text" name="q" class="form-control" placeholder="Cari nama, desain, atau jenis..."
                        value="{{ request('q') }}">
                </div>
                <div class="col-6 col-lg-2">
                    <select name="kategori" class="form-select">
                        <option value="">Semua Acara</option>
                        @foreach ($kategori as $k)
                            <option value="{{ $k->slug }}" @selected(request('kategori') === $k->slug)>{{ $k->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <select name="jenis" class="form-select">
                        <option value="">Semua Jenis</option>
                        @foreach ($jenisList as $j)
                            <option value="{{ $j }}" @selected(request('jenis') === $j)>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <select name="sort" class="form-select">
                        <option value="">Terbaru</option>
                        <option value="termurah" @selected(request('sort') === 'termurah')>Harga Terendah</option>
                        <option value="termahal" @selected(request('sort') === 'termahal')>Harga Tertinggi</option>
                    </select>
                </div>
                <div class="col-6 col-lg-2 d-grid">
                    <button class="btn btn-primary"><i class="bi bi-search"></i> Cari</button>
                </div>
            </div>
        </div>
    </form>

    <div class="mb-3 d-flex flex-wrap gap-2">
        <a href="{{ route('store.katalog') }}"
            class="chip text-decoration-none {{ request('kategori') ? '' : 'fw-bold' }}">Semua</a>
        @foreach ($kategori as $k)
            <a href="{{ route('store.katalog', ['kategori' => $k->slug]) }}"
                class="chip chip-kategori kat-{{ $k->slug }} text-decoration-none {{ request('kategori') === $k->slug ? 'fw-bold border border-dark' : '' }}">{{ $k->nama }}</a>
        @endforeach
    </div>

    @if ($produk->count())
        <div class="row g-4">
            @foreach ($produk as $p)
                <div class="col-6 col-lg-4">@include('store._kartu', ['produk' => $p])</div>
            @endforeach
        </div>
        <div class="mt-4 d-flex justify-content-center">{{ $produk->links() }}</div>
    @else
        <div class="card shadow-sm text-center p-5">
            <i class="bi bi-search fs-1 text-tan"></i>
            <h5 class="mt-2">Papan bunga tidak ditemukan</h5>
            <p class="text-tan mb-3">Coba ubah kata kunci atau pesan papan bunga custom sesuai keinginan Anda.</p>
            <div><a href="{{ route('pesanan.create') }}" class="btn btn-ff-amber">Pesan Papan Bunga Custom</a></div>
        </div>
    @endif

@endsection
