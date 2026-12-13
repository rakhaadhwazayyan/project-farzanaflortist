<div class="card h-100 shadow-sm kartu-produk">
    <a href="{{ route('store.produk', $produk) }}">
        <img src="{{ $produk->foto_url }}" class="gambar" alt="{{ $produk->nama }}" loading="lazy">
    </a>
    <div class="card-body pb-2">
        <span class="chip chip-kategori kat-{{ $produk->kategori->slug }}">{{ $produk->kategori->nama }}</span>
        <h6 class="mt-2 mb-1"><a href="{{ route('store.produk', $produk) }}" class="text-decoration-none">{{ $produk->nama }}</a></h6>
        <div class="small text-tan mb-2">{{ $produk->jenis }} &bull; {{ $produk->ukuran }}</div>
        <div class="harga">@rupiah($produk->harga)</div>
    </div>
    <div class="card-footer bg-white border-0 pt-0 pb-3 d-grid gap-2">
        <a href="{{ route('store.produk', $produk) }}" class="btn btn-outline-primary btn-sm">Lihat Detail</a>
        <a href="{{ route('pesanan.create', ['produk' => $produk->id]) }}" class="btn btn-ff-amber btn-sm"><i class="bi bi-bag-plus"></i> Pesan Model Ini</a>
    </div>
</div>
