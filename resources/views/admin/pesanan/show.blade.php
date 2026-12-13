@extends('layouts.admin.app')
@section('title', 'Pesanan '.$pesanan->kode)
@section('content')
@php
    $isAdmin = auth()->user()->isAdmin();
    [$labelBayar, $warnaBayar] = $pesanan->status_pembayaran;
@endphp

<div class="py-4 d-flex flex-wrap justify-content-between align-items-start gap-2">
    <div>
        <a href="{{ route('admin.pesanan.index') }}" class="small">&larr; Daftar pesanan</a>
        <h1 class="h4 mb-1">Pesanan {{ $pesanan->kode }}</h1>
        <span class="badge bg-{{ $pesanan->status_badge }}">{{ $pesanan->status_label }}</span>
        <span class="badge bg-{{ $warnaBayar }}">{{ $labelBayar }}</span>
    </div>
    @if ($isAdmin)
        <a href="{{ route('admin.pesanan.edit', $pesanan) }}" class="btn btn-secondary"><i class="bi bi-pencil"></i> Ubah Detail</a>
    @endif
</div>

<div class="row">
    <div class="col-xl-7">
        {{-- Tahap 1: konfirmasi --}}
        @if ($isAdmin && $pesanan->status === 'menunggu_konfirmasi')
            <div class="card border-0 shadow mb-4 border-start border-warning border-4">
                <div class="card-body">
                    <h5><i class="bi bi-patch-check"></i> Konfirmasi Model & Detail Pesanan</h5>
                    <p class="small">Pastikan model dan detail sudah sesuai dengan pelanggan (via chat di bawah atau WhatsApp), lalu tetapkan total biaya.</p>
                    <form method="POST" action="{{ route('admin.pesanan.konfirmasi', $pesanan) }}">
                        @csrf @method('PATCH')
                        <div class="row g-3">
                            <div class="col-md-5">
                                <label class="form-label">Total biaya final (Rp)</label>
                                <input type="number" name="total" min="1" class="form-control" value="{{ old('total', $pesanan->total ?: '') }}">
                                <div class="form-text">DP {{ config('farzana.dp_persen') }}% akan dihitung otomatis.</div>
                            </div>
                            <div class="col-md-7">
                                <label class="form-label">Catatan untuk pelanggan / alasan penolakan</label>
                                <input type="text" name="catatan_admin" class="form-control" maxlength="1000" value="{{ old('catatan_admin') }}">
                            </div>
                        </div>
                        <div class="mt-3 d-flex gap-2">
                            <button name="aksi" value="terima" class="btn btn-success">Konfirmasi Pesanan</button>
                            <button name="aksi" value="tolak" class="btn btn-outline-danger" onclick="return confirm('Batalkan pesanan ini?')">Tolak / Batalkan</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        {{-- Detail --}}
        <div class="card border-0 shadow mb-4">
            <div class="card-body">
                <h5 class="mb-3">Detail Pesanan</h5>
                <div class="row">
                    @if ($pesanan->produk)
                        <div class="col-md-3 mb-3"><img src="{{ $pesanan->produk->foto_url }}" class="img-fluid rounded zoomable" alt=""></div>
                    @endif
                    <div class="{{ $pesanan->produk ? 'col-md-9' : 'col-12' }}">
                        <table class="table table-borderless tabel-info mb-0">
                            <tr><th>Model</th><td>{{ $pesanan->nama_produk }}</td></tr>
                            <tr><th>Jenis / Ukuran</th><td>{{ $pesanan->jenis }} &bull; {{ $pesanan->ukuran }}</td></tr>
                            <tr><th>Desain</th><td>{{ $pesanan->desain }}</td></tr>
                            <tr><th>Teks ucapan</th><td>{!! nl2br(e($pesanan->teks_ucapan)) !!}</td></tr>
                            <tr><th>Pengirim</th><td>{{ $pesanan->nama_pengirim }}</td></tr>
                            <tr><th>Penerima / acara</th><td>{{ $pesanan->nama_penerima }}</td></tr>
                            <tr><th>Lokasi</th><td>{{ $pesanan->alamat_pengiriman }}</td></tr>
                            <tr><th>Tanggal & jam</th><td>{{ $pesanan->tanggal_acara->translatedFormat('l, d F Y') }} {{ $pesanan->jam_kirim }}</td></tr>
                            <tr><th>Telepon lokasi</th><td>{{ $pesanan->telepon_penerima ?: '-' }}</td></tr>
                            <tr><th>Catatan</th><td>{{ $pesanan->catatan ?: '-' }}</td></tr>
                            @if ($pesanan->catatan_admin)<tr><th>Catatan admin</th><td>{{ $pesanan->catatan_admin }}</td></tr>@endif
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tahap 2 & 3: perkembangan --}}
        @if ($isAdmin && ! in_array($pesanan->status, ['menunggu_konfirmasi', 'dibatalkan']))
            <div class="card border-0 shadow mb-4">
                <div class="card-body">
                    <h5><i class="bi bi-scissors"></i> Perbarui Perkembangan</h5>
                    @if ($pesanan->terbayar <= 0)
                        <div class="alert alert-warning py-2">Pembayaran belum terverifikasi. Status pembuatan baru dapat diubah setelah DP/pembayaran penuh diverifikasi.</div>
                    @endif
                    <form method="POST" action="{{ route('admin.pesanan.status', $pesanan) }}" enctype="multipart/form-data">
                        @csrf @method('PATCH')
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Status baru</label>
                                <select name="status" class="form-select" required>
                                    @foreach (['diproses' => 'Sedang Dibuat', 'dikirim' => 'Dikirim & Dipasang', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $v => $l)
                                        <option value="{{ $v }}" @selected($pesanan->status === $v)>{{ $l }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">Keterangan perkembangan (dilihat pelanggan)</label>
                                <input type="text" name="keterangan" class="form-control" maxlength="1000" placeholder="Contoh: Rangka selesai, sedang merangkai bunga.">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Foto progres (opsional)</label>
                                <input type="file" name="foto" accept="image/*" class="form-control">
                            </div>
                        </div>
                        <button class="btn btn-primary mt-3">Simpan & Beri Tahu Pelanggan</button>
                    </form>
                </div>
            </div>
        @endif

        {{-- Dokumentasi --}}
        @if (in_array($pesanan->status, ['dikirim', 'selesai']))
            <div class="card border-0 shadow mb-4 {{ $pesanan->dokumentasi_diminta_at && ! $pesanan->foto_dokumentasi ? 'border-start border-warning border-4' : '' }}">
                <div class="card-body">
                    <h5><i class="bi bi-camera"></i> Foto Dokumentasi Pemasangan</h5>
                    @if ($pesanan->dokumentasi_diminta_at && ! $pesanan->foto_dokumentasi)
                        <div class="alert alert-warning py-2">Pelanggan meminta foto dokumentasi {{ $pesanan->dokumentasi_diminta_at->diffForHumans() }}.</div>
                    @endif
                    @if ($pesanan->foto_dokumentasi_url)
                        <img src="{{ $pesanan->foto_dokumentasi_url }}" class="img-fluid rounded mb-3 zoomable" style="max-height:260px" alt="">
                    @endif
                    @if ($isAdmin)
                        <form method="POST" action="{{ route('admin.pesanan.dokumentasi', $pesanan) }}" enctype="multipart/form-data" class="d-flex gap-2 flex-wrap">
                            @csrf
                            <input type="file" name="foto" accept="image/*" class="form-control" style="max-width:320px" required>
                            <button class="btn btn-primary">{{ $pesanan->foto_dokumentasi ? 'Ganti Foto' : 'Unggah Foto' }}</button>
                        </form>
                    @endif
                    @if ($linkWa)
                        <a href="{{ $linkWa }}" target="_blank" rel="noopener" class="btn btn-success mt-3"><i class="bi bi-whatsapp"></i> Kirim ke WhatsApp Pelanggan</a>
                        <div class="form-text">Tombol membuka chat WhatsApp pelanggan dengan pesan siap kirim. Lampirkan foto dokumentasi di chat.</div>
                    @endif
                </div>
            </div>
        @endif

        <div class="card border-0 shadow mb-4">
            <div class="card-body">
                <h5 class="mb-3">Riwayat Perkembangan</h5>
                @include('pesanan._timeline')
            </div>
        </div>
    </div>

    <div class="col-xl-5">
        <div class="card border-0 shadow mb-4">
            <div class="card-body">
                <h5>Pelanggan</h5>
                <div class="fw-bold">{{ $pesanan->user->name }}</div>
                <div class="small">{{ $pesanan->user->email }}</div>
                <div class="small mb-2">{{ $pesanan->user->phone ?: 'Telepon belum diisi' }}</div>
                @if ($pesanan->user->phone)
                    <a target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary"
                        href="{{ \App\Support\Util::linkWa($pesanan->user->phone, 'Halo '.$pesanan->user->name.', ini Farzana Florist terkait pesanan '.$pesanan->kode.'.') }}">
                        <i class="bi bi-whatsapp"></i> Chat WhatsApp
                    </a>
                @endif
            </div>
        </div>

        <div class="card border-0 shadow mb-4">
            <div class="card-body">
                <h5>Biaya & Pembayaran</h5>
                <table class="table table-borderless mb-2">
                    <tr><td>Estimasi awal</td><td class="text-end">@rupiah($pesanan->harga)</td></tr>
                    <tr><td>Total final</td><td class="text-end fw-bold">@rupiah($pesanan->total)</td></tr>
                    <tr><td>Terverifikasi</td><td class="text-end">@rupiah($pesanan->terbayar)</td></tr>
                    <tr><td>Sisa tagihan</td><td class="text-end fw-bold">@rupiah($pesanan->status === 'dibatalkan' ? 0 : $pesanan->sisa)</td></tr>
                </table>
                @forelse ($pesanan->pembayaran->sortByDesc('created_at') as $b)
                    <div class="border rounded p-2 mb-2">
                        <div class="d-flex gap-2 align-items-center">
                            <img src="{{ $b->bukti_url }}" class="bukti-thumb zoomable" alt="Bukti">
                            <div class="flex-grow-1 small">
                                <strong>{{ $b->tipe_label }}</strong> &bull; @rupiah($b->jumlah)<br>
                                {{ $b->bank_pengirim ?: '-' }} &bull; {{ $b->created_at->translatedFormat('d M Y H:i') }}
                                @if ($b->catatan_admin)<br><span class="text-danger">{{ $b->catatan_admin }}</span>@endif
                            </div>
                            <span class="badge bg-{{ $b->status_badge }}">{{ ucfirst($b->status) }}</span>
                        </div>
                        @if ($isAdmin && $b->status === 'menunggu')
                            <div class="d-flex gap-2 mt-2">
                                <form method="POST" action="{{ route('admin.pembayaran.verifikasi', $b) }}">@csrf @method('PATCH')<button class="btn btn-success btn-sm">Verifikasi</button></form>
                                <form method="POST" action="{{ route('admin.pembayaran.tolak', $b) }}" class="d-flex gap-1 flex-grow-1">
                                    @csrf @method('PATCH')
                                    <input type="text" name="catatan_admin" class="form-control form-control-sm" placeholder="Alasan penolakan" required>
                                    <button class="btn btn-outline-danger btn-sm">Tolak</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-muted small">Belum ada bukti pembayaran.</div>
                @endforelse
            </div>
        </div>

        <div class="card border-0 shadow mb-4">
            <div class="card-body">
                <h5>Percakapan dengan Pelanggan</h5>
                @if ($isAdmin)
                    @include('pesanan._chat', ['aksi' => route('admin.pesanan.pesan', $pesanan), 'placeholder' => 'Balas pelanggan / informasikan progres...'])
                @else
                    <div class="chat-box">
                        @forelse ($pesanan->pesan as $m)
                            <div class="chat-baris"><div class="chat-gelembung"><span class="chat-nama">{{ $m->user->name }}</span>{{ $m->isi }}</div></div>
                        @empty
                            <div class="text-muted small text-center">Belum ada percakapan.</div>
                        @endforelse
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
