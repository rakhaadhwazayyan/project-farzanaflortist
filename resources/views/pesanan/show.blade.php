@extends('layouts.store')
@section('title', 'Pesanan '.$pesanan->kode)
@section('content')

@php
    $badgeTeks = fn ($b) => in_array($b, ['warning', 'info']) ? 'text-dark' : '';
    [$labelBayar, $warnaBayar] = $pesanan->status_pembayaran;
@endphp

@if (session('pesanan_baru'))
    <div class="card border-0 shadow-sm mb-4" style="background:#FFF1CC">
        <div class="card-body text-center py-4">
            <i class="bi bi-check-circle-fill fs-1" style="color:#493B32"></i>
            <h3 class="mt-2">Pesanan berhasil dikirim!</h3>
            <p class="mb-1">Nomor pesanan Anda: <strong class="fs-5">{{ $pesanan->kode }}</strong></p>
            <p class="mb-0">Admin Farzana Florist akan memeriksa model dan detail pesanan. Anda akan mendapat <strong>notifikasi</strong> begitu pesanan dikonfirmasi, lalu silakan lakukan pembayaran DP atau pembayaran penuh.</p>
        </div>
    </div>
@endif

<div class="d-flex flex-wrap justify-content-between align-items-start mb-3 gap-2">
    <div>
        <a href="{{ route('pesanan.index') }}" class="small"><i class="bi bi-arrow-left"></i> Riwayat pesanan</a>
        <h2 class="mb-0">Pesanan {{ $pesanan->kode }}</h2>
        <div class="text-tan small">Dibuat {{ $pesanan->created_at->translatedFormat('d F Y, H:i') }}</div>
    </div>
    <div class="text-end">
        <span class="badge fs-6 bg-{{ $pesanan->status_badge }} {{ $badgeTeks($pesanan->status_badge) }}"><i class="bi {{ $pesanan->status_ikon }}"></i> {{ $pesanan->status_label }}</span>
        <span class="badge fs-6 bg-{{ $warnaBayar }} {{ $badgeTeks($warnaBayar) }}">{{ $labelBayar }}</span>
    </div>
</div>

{{-- Stepper status (ID-C1) --}}
<div class="card shadow-sm mb-4">
    <div class="card-body">
        @if ($pesanan->status === 'dibatalkan')
            <div class="alert alert-danger mb-0">
                <strong><i class="bi bi-x-circle"></i> Pesanan dibatalkan.</strong>
                @if ($pesanan->catatan_admin) Alasan: {{ $pesanan->catatan_admin }} @endif
            </div>
        @else
            <ul class="status-stepper">
                @foreach (\App\Models\Pesanan::TAHAP as $i => $tahap)
                    @php $kelas = $i < $pesanan->indeks_tahap ? 'selesai' : ($i === $pesanan->indeks_tahap ? 'aktif' : ''); @endphp
                    <li class="{{ $kelas }}">
                        <div class="titik"><i class="bi {{ $kelas === 'selesai' ? 'bi-check-lg' : \App\Models\Pesanan::STATUS[$tahap][2] }}"></i></div>
                        {{ \App\Models\Pesanan::STATUS[$tahap][0] }}
                    </li>
                @endforeach
            </ul>
            @php
                $petunjuk = [
                    'menunggu_konfirmasi' => 'Admin sedang memeriksa model dan detail pesanan Anda.',
                    'dikonfirmasi' => 'Pesanan dikonfirmasi. Silakan bayar DP atau pembayaran penuh pada kolom pembayaran.',
                    'diproses' => 'Pembayaran diterima. Papan bunga Anda sedang dibuat.',
                    'dikirim' => 'Papan bunga dalam pengiriman / pemasangan di lokasi acara.',
                    'selesai' => 'Pesanan selesai. Terima kasih!',
                ];
            @endphp
            <p class="text-center mt-3 mb-0 text-tan">{{ $petunjuk[$pesanan->status] ?? '' }}</p>
        @endif
    </div>
</div>

<div class="row g-4">
    {{-- KIRI --}}
    <div class="col-lg-7">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="mb-0">Detail Pesanan</h5>
                    @if ($pesanan->bisaDiubahPelanggan())
                        <div class="d-flex gap-2">
                            <a href="{{ route('pesanan.edit', $pesanan) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil"></i> Ubah</a>
                            <form method="POST" action="{{ route('pesanan.destroy', $pesanan) }}" onsubmit="return confirm('Hapus pesanan ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i> Hapus</button>
                            </form>
                        </div>
                    @endif
                </div>
                <div class="row">
                    @if ($pesanan->produk)
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('store.produk', $pesanan->produk) }}"><img src="{{ $pesanan->produk->foto_url }}" class="img-fluid rounded" alt=""></a>
                        </div>
                    @endif
                    <div class="{{ $pesanan->produk ? 'col-md-8' : 'col-12' }}">
                        <table class="table table-borderless tabel-info mb-0">
                            <tr><th>Model</th><td>{{ $pesanan->nama_produk }}</td></tr>
                            <tr><th>Jenis</th><td>{{ $pesanan->jenis }}</td></tr>
                            <tr><th>Ukuran</th><td>{{ $pesanan->ukuran }}</td></tr>
                            <tr><th>Desain</th><td>{{ $pesanan->desain }}</td></tr>
                            <tr><th>Teks ucapan</th><td>{!! nl2br(e($pesanan->teks_ucapan)) !!}</td></tr>
                            <tr><th>Pengirim</th><td>{{ $pesanan->nama_pengirim }}</td></tr>
                            <tr><th>Penerima / acara</th><td>{{ $pesanan->nama_penerima }}</td></tr>
                        </table>
                    </div>
                </div>
                <hr>
                <table class="table table-borderless tabel-info mb-0">
                    <tr><th>Lokasi pemasangan</th><td>{{ $pesanan->alamat_pengiriman }}</td></tr>
                    <tr><th>Tanggal acara</th><td>{{ $pesanan->tanggal_acara->translatedFormat('l, d F Y') }} {{ $pesanan->jam_kirim ? '• '.$pesanan->jam_kirim : '' }}</td></tr>
                    <tr><th>Telepon lokasi</th><td>{{ $pesanan->telepon_penerima ?: '-' }}</td></tr>
                    <tr><th>Catatan</th><td>{{ $pesanan->catatan ?: '-' }}</td></tr>
                    @if ($pesanan->catatan_admin && $pesanan->status !== 'dibatalkan')
                        <tr><th>Catatan admin</th><td>{{ $pesanan->catatan_admin }}</td></tr>
                    @endif
                </table>
            </div>
        </div>

        {{-- Foto dokumentasi --}}
        @if (in_array($pesanan->status, ['dikirim', 'selesai']))
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5><i class="bi bi-camera"></i> Foto Dokumentasi Pemasangan</h5>
                    @if ($pesanan->foto_dokumentasi_url)
                        <img src="{{ $pesanan->foto_dokumentasi_url }}" class="img-fluid rounded zoomable" style="max-height:340px" alt="Dokumentasi pemasangan">
                        <p class="small text-tan mt-2 mb-0">Bukti penyelesaian pesanan. Admin juga mengirimkannya melalui WhatsApp.</p>
                    @elseif ($pesanan->dokumentasi_diminta_at)
                        <div class="alert alert-info mb-0"><i class="bi bi-hourglass-split"></i> Permintaan dikirim {{ $pesanan->dokumentasi_diminta_at->diffForHumans() }}. Admin akan mengirimkan fotonya segera.</div>
                    @else
                        <p>Papan bunga sudah dipasang? Minta foto dokumentasi sebagai bukti penyelesaian pesanan.</p>
                        <form method="POST" action="{{ route('pesanan.minta-dokumentasi', $pesanan) }}">
                            @csrf
                            <button class="btn btn-ff-amber"><i class="bi bi-camera"></i> Minta Foto Dokumentasi</button>
                        </form>
                    @endif
                </div>
            </div>
        @endif

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="mb-3"><i class="bi bi-clock-history"></i> Perkembangan Pesanan</h5>
                @include('pesanan._timeline')
            </div>
        </div>
    </div>

    {{-- KANAN --}}
    <div class="col-lg-5">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="mb-3"><i class="bi bi-receipt"></i> Biaya & Pembayaran</h5>
                <table class="table table-borderless mb-2">
                    <tr><td class="text-tan">Total biaya</td><td class="text-end fw-bold">{{ $pesanan->status === 'menunggu_konfirmasi' ? 'Menunggu admin' : \App\Support\Util::rupiah($pesanan->total) }}</td></tr>
                    <tr><td class="text-tan">Sudah dibayar</td><td class="text-end">@rupiah($pesanan->terbayar)</td></tr>
                    <tr><td class="text-tan">Sisa tagihan</td><td class="text-end fw-bold">{{ $pesanan->status === 'menunggu_konfirmasi' ? '-' : \App\Support\Util::rupiah($pesanan->status === 'dibatalkan' ? 0 : $pesanan->sisa) }}</td></tr>
                </table>

                @if ($pesanan->bisaBayar())
                    <hr>
                    @if ($pesanan->adaMenungguVerifikasi())
                        <div class="alert alert-warning mb-0"><i class="bi bi-hourglass-split"></i> Bukti pembayaran Anda sedang diperiksa admin.</div>
                    @else
                        <h6>Rekening Pembayaran</h6>
                        <ul class="list-unstyled small">
                            @foreach (config('farzana.rekening') as $r)
                                <li class="mb-1"><strong>{{ $r['bank'] }}</strong> &mdash; {{ $r['nomor'] }} <span class="text-tan">a.n. {{ $r['atas_nama'] }}</span></li>
                            @endforeach
                        </ul>

                        <form method="POST" action="{{ route('pesanan.bayar', $pesanan) }}" enctype="multipart/form-data">
                            @csrf
                            @if ($pesanan->terbayar <= 0)
                                <label class="form-label fw-semibold">Pilih pembayaran</label>
                                <div class="form-check border rounded p-2 ps-4 mb-2">
                                    <input class="form-check-input" type="radio" name="tipe" id="tipeDp" value="dp" checked>
                                    <label class="form-check-label w-100" for="tipeDp">Uang Muka (DP {{ config('farzana.dp_persen') }}%) <strong class="float-end">@rupiah($pesanan->jumlahDp())</strong></label>
                                </div>
                                <div class="form-check border rounded p-2 ps-4 mb-3">
                                    <input class="form-check-input" type="radio" name="tipe" id="tipePenuh" value="penuh">
                                    <label class="form-check-label w-100" for="tipePenuh">Pembayaran Penuh <strong class="float-end">@rupiah($pesanan->total)</strong></label>
                                </div>
                            @else
                                <input type="hidden" name="tipe" value="pelunasan">
                                <div class="alert alert-info py-2">Pelunasan: <strong>@rupiah($pesanan->sisa)</strong></div>
                            @endif
                            <div class="mb-2">
                                <label class="form-label">Bank / e-wallet pengirim</label>
                                <input type="text" name="bank_pengirim" class="form-control" maxlength="100" placeholder="Contoh: BCA a.n. Andi">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Bukti transfer <span class="text-danger">*</span></label>
                                <input type="file" name="bukti" class="form-control" accept="image/*" required>
                                <div class="form-text">Format gambar (JPG/PNG), maks. 4 MB.</div>
                            </div>
                            <button class="btn btn-primary w-100"><i class="bi bi-upload"></i> Kirim Bukti Pembayaran</button>
                        </form>
                    @endif
                @endif

                @if ($pesanan->pembayaran->count())
                    <hr>
                    <h6>Riwayat Pembayaran</h6>
                    @foreach ($pesanan->pembayaran->sortByDesc('created_at') as $b)
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <img src="{{ $b->bukti_url }}" class="bukti-thumb zoomable" alt="Bukti">
                            <div class="flex-grow-1 small">
                                <div class="fw-semibold">{{ $b->tipe_label }} &bull; @rupiah($b->jumlah)</div>
                                <div class="text-tan">{{ $b->created_at->translatedFormat('d M Y H:i') }}</div>
                                @if ($b->status === 'ditolak' && $b->catatan_admin)
                                    <div class="text-danger">Ditolak: {{ $b->catatan_admin }}</div>
                                @endif
                            </div>
                            <span class="badge bg-{{ $b->status_badge }} {{ $badgeTeks($b->status_badge) }}">{{ ucfirst($b->status) }}</span>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="mb-1"><i class="bi bi-chat-dots"></i> Tanya Progres ke Admin</h5>
                <p class="small text-tan">Ingin tahu perkembangan pembuatan? Tulis pertanyaan Anda di sini.</p>
                @include('pesanan._chat', ['aksi' => route('pesanan.pesan', $pesanan), 'placeholder' => 'Contoh: Bagaimana perkembangan papan bunga saya?'])
                <a target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm mt-3"
                    href="https://wa.me/{{ config('farzana.whatsapp') }}?text={{ rawurlencode('Halo Farzana Florist, saya ingin menanyakan pesanan '.$pesanan->kode) }}">
                    <i class="bi bi-whatsapp"></i> Hubungi via WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
