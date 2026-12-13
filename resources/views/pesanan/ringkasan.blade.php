@extends('layouts.store')
@section('title', 'Ringkasan Pesanan')
@section('content')

<h2 class="mb-1">Ringkasan Pesanan</h2>
<p class="text-tan">Periksa kembali pesanan Anda sebelum dikirim. Pesanan belum tersimpan sampai Anda menekan <strong>Konfirmasi &amp; Kirim</strong>.</p>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h5 class="mb-3">Model Papan Bunga</h5>
                <div class="row">
                    @if ($produk)
                        <div class="col-md-4 mb-3"><img src="{{ $produk->foto_url }}" class="img-fluid rounded" alt="{{ $produk->nama }}"></div>
                    @endif
                    <div class="{{ $produk ? 'col-md-8' : 'col-12' }}">
                        <table class="table table-borderless tabel-info mb-0">
                            <tr><th>Model katalog</th><td>{{ $produk->nama ?? 'Desain custom' }}</td></tr>
                            <tr><th>Jenis</th><td>{{ $draft['jenis'] }}</td></tr>
                            <tr><th>Ukuran</th><td>{{ $draft['ukuran'] }}</td></tr>
                            <tr><th>Desain</th><td>{{ $draft['desain'] }}</td></tr>
                            <tr><th>Teks ucapan</th><td>{!! nl2br(e($draft['teks_ucapan'])) !!}</td></tr>
                            <tr><th>Pengirim</th><td>{{ $draft['nama_pengirim'] }}</td></tr>
                            <tr><th>Penerima / acara</th><td>{{ $draft['nama_penerima'] }}</td></tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Pengiriman & Pemasangan</h5>
                <table class="table table-borderless tabel-info mb-0">
                    <tr><th>Alamat</th><td>{{ $draft['alamat_pengiriman'] }}</td></tr>
                    <tr><th>Tanggal acara</th><td>{{ \Illuminate\Support\Carbon::parse($draft['tanggal_acara'])->translatedFormat('l, d F Y') }}</td></tr>
                    <tr><th>Jam tiba</th><td>{{ $draft['jam_kirim'] ?? '-' }}</td></tr>
                    <tr><th>Telepon lokasi</th><td>{{ $draft['telepon_penerima'] ?? '-' }}</td></tr>
                    <tr><th>Catatan</th><td>{{ $draft['catatan'] ?? '-' }}</td></tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm position-sticky" style="top:90px">
            <div class="card-body">
                <h5>Estimasi Biaya</h5>
                <div class="harga fs-3">{{ $produk ? \App\Support\Util::rupiah($produk->harga) : 'Ditentukan admin' }}</div>
                <p class="small text-tan">Total final akan dikonfirmasi admin. Setelah itu Anda dapat membayar DP {{ config('farzana.dp_persen') }}% atau pembayaran penuh.</p>
                <form method="POST" action="{{ route('pesanan.store') }}" class="d-grid gap-2">
                    @csrf
                    <button class="btn btn-ff-amber btn-lg"><i class="bi bi-send-check"></i> Konfirmasi &amp; Kirim</button>
                    <a href="{{ route('pesanan.create') }}" class="btn btn-outline-primary"><i class="bi bi-pencil"></i> Ubah Pesanan</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
