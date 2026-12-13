@extends('layouts.store')
@section('title', 'Masuk')
@section('content')
<div class="auth-card">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h2 class="text-center mb-1">Masuk</h2>
            <p class="text-center text-tan">Masuk untuk memesan dan memantau papan bunga Anda.</p>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Kata Sandi</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
                <button class="btn btn-ff-dark btn-primary w-100">Masuk</button>
            </form>
            <p class="text-center mt-3 mb-0">Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold">Daftar</a></p>
        </div>
    </div>
    <div class="card mt-3 border-0 bg-transparent">
        <div class="card-body small text-tan text-center">
            Akun contoh (kata sandi <strong>password</strong>):<br>
            owner@farzana.test &bull; admin@farzana.test &bull; customer@farzana.test
        </div>
    </div>
</div>
@endsection
