@extends($user->isCustomer() ? 'layouts.store' : 'layouts.admin.app')
@section('title', 'Profil Saya')
@section('content')

<div class="{{ $user->isCustomer() ? 'mb-3' : 'py-4' }}">
    <h2 class="{{ $user->isCustomer() ? '' : 'h4' }} mb-0">Profil Saya</h2>
    <p class="text-tan mb-0">Peran: <strong>{{ $user->role_label }}</strong></p>
</div>

<div class="card shadow-sm border-0" style="max-width:720px">
    <div class="card-body">
        <form method="POST" action="{{ route('profil.update') }}">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">No. WhatsApp</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" rows="2" class="form-control">{{ old('alamat', $user->alamat) }}</textarea>
                </div>
                <div class="col-12"><hr><small class="text-tan">Kosongkan jika tidak ingin mengganti kata sandi.</small></div>
                <div class="col-md-6">
                    <label class="form-label">Kata sandi baru</label>
                    <input type="password" name="password" class="form-control" minlength="6">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Ulangi kata sandi baru</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>
            </div>
            <button class="btn btn-primary mt-4"><i class="bi bi-save"></i> Simpan</button>
        </form>
    </div>
</div>
@endsection
