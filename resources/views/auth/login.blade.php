@extends('layouts.store')
@section('title', 'Masuk')
@section('content')
<div class="auth-card">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h2 class="text-center mb-1">Welcome Back!</h2>
            <p class="text-center text-tan">Masuk untuk memesan dan memantau papan bunga Anda.</p>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror" required autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-2">
                    <label class="form-label" for="password">Kata Sandi</label>
                    <div class="input-group">
                        <input type="password" id="password" name="password" class="form-control" required>
                        <button type="button" class="btn btn-outline-secondary" data-toggle-password="password"
                            aria-label="Tampilkan atau sembunyikan kata sandi"><i class="bi bi-eye"></i></button>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check mb-0">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    <a class="small" target="_blank" rel="noopener"
                        href="https://wa.me/{{ config('farzana.whatsapp') }}?text={{ rawurlencode('Halo Farzana Florist, saya lupa kata sandi akun saya. Email: ') }}">Lupa kata sandi?</a>
                </div>
                <button class="btn btn-primary w-100">SIGN IN</button>
            </form>
            <p class="text-center mt-3 mb-0">Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold">Daftar</a></p>
        </div>
    </div>
</div>
@endsection