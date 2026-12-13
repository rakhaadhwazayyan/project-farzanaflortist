<div class="mb-3">
    <label class="form-label">Nama kategori / kebutuhan acara</label>
    <input type="text" name="nama" class="form-control" required maxlength="100" value="{{ old('nama', $dataKategori->nama ?? '') }}">
</div>
<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" rows="3" class="form-control" maxlength="500">{{ old('deskripsi', $dataKategori->deskripsi ?? '') }}</textarea>
</div>
<button class="btn btn-primary">Simpan</button>
<a href="{{ route('admin.kategori.index') }}" class="btn btn-gray-200">Batal</a>
