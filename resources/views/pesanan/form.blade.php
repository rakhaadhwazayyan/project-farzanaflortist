@extends(! empty($layoutAdmin) ? 'layouts.admin.app' : 'layouts.store')
@section('title', $judul)
@section('content')

@php
    $admin = ! empty($layoutAdmin);
    $produkJson = $produkList->mapWithKeys(fn ($p) => [$p->id => [
        'jenis' => $p->jenis, 'desain' => $p->desain, 'ukuran' => $p->ukuran,
        'harga' => $p->harga, 'foto' => $p->foto_url, 'nama' => $p->nama,
    ]]);
@endphp

<div class="{{ $admin ? 'py-4' : '' }}">
    <h2 class="{{ $admin ? 'h4' : '' }} mb-1">{{ $judul }}</h2>
    <p class="text-tan">Isi detail pesanan dengan lengkap. Admin akan memeriksa dan mengonfirmasi model serta total biaya sebelum pembayaran.</p>
</div>

<form method="POST" action="{{ $action }}" class="row g-4">
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="mb-3"><i class="bi bi-flower2"></i> 1. Model Papan Bunga</h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Pilih dari katalog (opsional)</label>
                        <select name="produk_id" id="produk_id" class="form-select">
                            <option value="">— Desain custom (tanpa model katalog) —</option>
                            @foreach ($produkList as $p)
                                <option value="{{ $p->id }}" @selected(old('produk_id', $pesanan->produk_id) == $p->id)>{{ $p->nama }} — @rupiah($p->harga)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Jenis papan bunga <span class="text-danger">*</span></label>
                        <select name="jenis" id="jenis" class="form-select" required>
                            @foreach (config('farzana.jenis') as $j)
                                <option value="{{ $j }}" @selected(old('jenis', $pesanan->jenis) === $j)>{{ $j }}</option>
                            @endforeach
                            @if ($pesanan->jenis && ! in_array($pesanan->jenis, config('farzana.jenis'), true))
                                <option value="{{ $pesanan->jenis }}" selected>{{ $pesanan->jenis }}</option>
                            @endif
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Ukuran <span class="text-danger">*</span></label>
                        <select name="ukuran" id="ukuran" class="form-select" required>
                            @foreach (config('farzana.ukuran') as $u)
                                <option value="{{ $u }}" @selected(old('ukuran', $pesanan->ukuran) === $u)>{{ $u }}</option>
                            @endforeach
                            @if ($pesanan->ukuran && ! in_array($pesanan->ukuran, config('farzana.ukuran'), true))
                                <option value="{{ $pesanan->ukuran }}" selected>{{ $pesanan->ukuran }}</option>
                            @endif
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Desain / warna / bunga yang diinginkan <span class="text-danger">*</span></label>
                        <input type="text" name="desain" id="desain" class="form-control" maxlength="255" required
                            value="{{ old('desain', $pesanan->desain) }}" placeholder="Contoh: Mawar merah muda & putih, bingkai emas">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Teks ucapan pada papan <span class="text-danger">*</span></label>
                        <textarea name="teks_ucapan" rows="3" class="form-control" maxlength="500" required
                            placeholder="Contoh: Selamat Menikah Andi & Sari. Semoga sakinah mawaddah warahmah.">{{ old('teks_ucapan', $pesanan->teks_ucapan) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama pengirim (tertulis di papan) <span class="text-danger">*</span></label>
                        <input type="text" name="nama_pengirim" class="form-control" maxlength="150" required value="{{ old('nama_pengirim', $pesanan->nama_pengirim) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama penerima / acara <span class="text-danger">*</span></label>
                        <input type="text" name="nama_penerima" class="form-control" maxlength="150" required value="{{ old('nama_penerima', $pesanan->nama_penerima) }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="mb-3"><i class="bi bi-geo-alt"></i> 2. Pengiriman & Pemasangan</h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Alamat lokasi pemasangan <span class="text-danger">*</span></label>
                        <textarea name="alamat_pengiriman" rows="2" class="form-control" maxlength="500" required>{{ old('alamat_pengiriman', $pesanan->alamat_pengiriman) }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tanggal acara <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_acara" class="form-control" required
                            @unless($admin) min="{{ now()->toDateString() }}" @endunless
                            value="{{ old('tanggal_acara', optional($pesanan->tanggal_acara)->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Jam tiba di lokasi</label>
                        <input type="time" name="jam_kirim" class="form-control" value="{{ old('jam_kirim', $pesanan->jam_kirim) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">No. telepon di lokasi</label>
                        <input type="text" name="telepon_penerima" class="form-control" maxlength="25" value="{{ old('telepon_penerima', $pesanan->telepon_penerima) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Catatan tambahan</label>
                        <textarea name="catatan" rows="2" class="form-control" maxlength="1000" placeholder="Contoh: Dipasang di sisi kiri pintu masuk gedung.">{{ old('catatan', $pesanan->catatan) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm position-sticky" style="top:90px">
            <div class="card-body">
                <h5 class="mb-3">Model Terpilih</h5>
                <img id="pratinjauFoto" src="{{ asset('img/placeholder.svg') }}" class="img-fluid rounded mb-2" alt="Pratinjau" style="aspect-ratio:4/3;object-fit:cover;width:100%">
                <div id="pratinjauNama" class="fw-semibold">Desain custom</div>
                <div class="text-tan small mb-2">Estimasi harga</div>
                <div class="harga fs-4" id="pratinjauHarga">Ditentukan admin</div>
                <div class="form-text mb-3">Harga final dikonfirmasi admin setelah detail pesanan diperiksa.</div>
                <button class="btn btn-ff-amber w-100 btn-lg">{{ $tombol }}</button>
                @unless ($admin)
                    <a href="{{ route('pesanan.index') }}" class="btn btn-link w-100 mt-1">Batal</a>
                @else
                    <a href="{{ route('admin.pesanan.show', $pesanan) }}" class="btn btn-link w-100 mt-1">Batal</a>
                @endunless
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
    var DATA_PRODUK = @json($produkJson);
    var sel = document.getElementById('produk_id');

    function pilihOpsi(selectEl, nilai) {
        for (var i = 0; i < selectEl.options.length; i++) {
            if (selectEl.options[i].value === nilai) { selectEl.selectedIndex = i; return; }
        }
        var o = new Option(nilai, nilai, true, true);
        selectEl.add(o);
    }

    function perbarui(isiOtomatis) {
        var p = DATA_PRODUK[sel.value];
        var foto = document.getElementById('pratinjauFoto');
        if (!p) {
            foto.src = "{{ asset('img/placeholder.svg') }}";
            document.getElementById('pratinjauNama').textContent = 'Desain custom';
            document.getElementById('pratinjauHarga').textContent = 'Ditentukan admin';
            return;
        }
        foto.src = p.foto;
        document.getElementById('pratinjauNama').textContent = p.nama;
        document.getElementById('pratinjauHarga').textContent = 'Rp ' + Number(p.harga).toLocaleString('id-ID');
        if (isiOtomatis) {
            pilihOpsi(document.getElementById('jenis'), p.jenis);
            pilihOpsi(document.getElementById('ukuran'), p.ukuran);
            document.getElementById('desain').value = p.desain;
        }
    }

    sel.addEventListener('change', function () { perbarui(true); });
    perbarui(false);
</script>
@endpush
@endsection
