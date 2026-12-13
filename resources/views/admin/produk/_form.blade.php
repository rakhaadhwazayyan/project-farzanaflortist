@php $p = $dataProduk ?? null; @endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama produk</label>
        <input type="text" name="nama" class="form-control" required maxlength="150" value="{{ old('nama', $p->nama ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Kategori (kebutuhan acara)</label>
        <select name="kategori_id" class="form-select" required>
            <option value="">-- Pilih --</option>
            @foreach ($kategoriList as $k)
                <option value="{{ $k->id }}" @selected(old('kategori_id', $p->kategori_id ?? '') == $k->id)>{{ $k->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Jenis</label>
        <input type="text" name="jenis" list="daftarJenis" class="form-control" required maxlength="100" value="{{ old('jenis', $p->jenis ?? '') }}">
        <datalist id="daftarJenis">@foreach (config('farzana.jenis') as $j)<option value="{{ $j }}">@endforeach</datalist>
    </div>
    <div class="col-md-4">
        <label class="form-label">Ukuran</label>
        <input type="text" name="ukuran" list="daftarUkuran" class="form-control" required maxlength="100" value="{{ old('ukuran', $p->ukuran ?? '') }}">
        <datalist id="daftarUkuran">@foreach (config('farzana.ukuran') as $u)<option value="{{ $u }}">@endforeach</datalist>
    </div>
    <div class="col-md-4">
        <label class="form-label">Harga (Rp)</label>
        <input type="number" name="harga" class="form-control" required min="0" value="{{ old('harga', $p->harga ?? '') }}">
    </div>
    <div class="col-12">
        <label class="form-label">Desain</label>
        <input type="text" name="desain" class="form-control" required maxlength="255" value="{{ old('desain', $p->desain ?? '') }}">
    </div>
    <div class="col-12">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" rows="3" class="form-control" maxlength="2000">{{ old('deskripsi', $p->deskripsi ?? '') }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label">Foto utama {{ $p ? '(kosongkan jika tidak diganti)' : '' }}</label>
        <input type="file" name="foto" class="form-control" accept="image/*" {{ $p ? '' : 'required' }}>
        @if ($p)<img src="{{ $p->foto_url }}" class="foto-thumb mt-2" alt="">@endif
    </div>
    <div class="col-md-6">
        <label class="form-label">Tambah foto galeri (boleh banyak)</label>
        <input type="file" name="galeri[]" class="form-control" accept="image/*" multiple>
    </div>
    <div class="col-12">
        <div class="form-check">
            <input type="checkbox" name="aktif" value="1" id="aktif" class="form-check-input" @checked(old('aktif', $p->aktif ?? true))>
            <label for="aktif" class="form-check-label">Tampilkan di katalog</label>
        </div>
    </div>
</div>
<div class="mt-4">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.produk.index') }}" class="btn btn-gray-200">Batal</a>
</div>
