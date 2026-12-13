@extends('layouts.store')
@section('title', 'Galeri')
@section('content')

    <h2 class="mb-1">Galeri Papan Bunga</h2>
    <p class="text-tan">Lihat berbagai hasil karya kami tanpa perlu meminta admin mengirim foto satu per satu.</p>

    <div class="mb-4 d-flex flex-wrap gap-2">
        <a href="{{ route('store.galeri') }}"
            class="chip text-decoration-none {{ request('kategori') ? '' : 'fw-bold' }}">Semua</a>
        @foreach ($kategori as $k)
            <a href="{{ route('store.galeri', ['kategori' => $k->slug]) }}"
                class="chip chip-kategori kat-{{ $k->slug }} text-decoration-none {{ request('kategori') === $k->slug ? 'fw-bold border border-dark' : '' }}">{{ $k->nama }}</a>
        @endforeach
    </div>

    <div class="row g-3">
        @forelse ($foto as $f)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="galeri-item shadow-sm">
                    <img src="{{ $f->url }}" alt="{{ $f->produk->nama }}" class="zoomable" loading="lazy">
                    <div class="label">{{ $f->produk->nama }}</div>
                </div>
                <a href="{{ route('store.produk', $f->produk) }}" class="small d-block mt-1 text-center">Lihat detail &amp;
                    pesan</a>
            </div>
        @empty
            <div class="col-12">
                <div class="card p-5 text-center text-tan">Belum ada foto pada kategori ini.</div>
            </div>
        @endforelse
    </div>
    <div class="mt-4 d-flex justify-content-center">{{ $foto->links() }}</div>

@endsection
