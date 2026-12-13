@extends('layouts.store')
@section('title', 'Daftar')
@section('content')
<div class="auth-card">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h2 class="text-center mb-1">Buat Akun</h2>
            <p class="text-center text-tan">Daftar sebagai pelanggan Farzana Florist.</p>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                        class="form-control @error('name') is-invalid @enderror" required autofocus>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="phone">No. WhatsApp</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                        class="form-control @error('phone') is-invalid @enderror" placeholder="08xxxxxxxxxx" required>
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text">Dipakai admin untuk mengirim foto dokumentasi lewat WhatsApp.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Kata Sandi</label>
                    <div class="input-group has-validation">
                        <input type="password" id="password" name="password"
                            class="form-control @error('password') is-invalid @enderror" required minlength="6">
                        <button type="button" class="btn btn-outline-secondary" data-toggle-password="password"
                            aria-label="Tampilkan atau sembunyikan kata sandi"><i class="bi bi-eye"></i></button>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-text">Minimal 6 karakter.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password_confirmation">Ulangi Kata Sandi</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                </div>
                <button class="btn btn-primary w-100">Daftar</button>
            </form>
            <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold">Masuk</a></p>
        </div>
    </div>
</div>
@endsection