@php $u = $dataPelanggan ?? null; @endphp
<div class="row g-3">
    <div class="col-md-6"><label class="form-label">Nama</label><input type="text" name="name" class="form-control" required value="{{ old('name', $u->name ?? '') }}"></div>
    <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required value="{{ old('email', $u->email ?? '') }}"></div>
    <div class="col-md-6"><label class="form-label">No. WhatsApp</label><input type="text" name="phone" class="form-control" value="{{ old('phone', $u->phone ?? '') }}"></div>
    <div class="col-md-6"><label class="form-label">Alamat</label><input type="text" name="alamat" class="form-control" value="{{ old('alamat', $u->alamat ?? '') }}"></div>
    <div class="col-md-6"><label class="form-label">Kata sandi {{ $u ? '(kosongkan jika tidak diganti)' : '' }}</label><input type="password" name="password" class="form-control" minlength="6" {{ $u ? '' : 'required' }}></div>
    <div class="col-md-6"><label class="form-label">Ulangi kata sandi</label><input type="password" name="password_confirmation" class="form-control"></div>
</div>
<div class="mt-4"><button class="btn btn-primary">Simpan</button> <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-gray-200">Batal</a></div>
