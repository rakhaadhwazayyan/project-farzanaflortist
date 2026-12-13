<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\Owner;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Publik: katalog, detail produk, galeri (F-01)
|--------------------------------------------------------------------------
*/
Route::get('/', [StoreController::class, 'home'])->name('store.home');
Route::get('/katalog', [StoreController::class, 'katalog'])->name('store.katalog');
Route::get('/produk/{produk:slug}', [StoreController::class, 'produk'])->name('store.produk');
Route::get('/galeri', [StoreController::class, 'galeri'])->name('store.galeri');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
});
Route::post('logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Semua pengguna yang login
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::get('notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'baca'])->name('notifikasi.baca');
    Route::post('notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');

    Route::get('profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('profil', [ProfilController::class, 'update'])->name('profil.update');
});

/*
|--------------------------------------------------------------------------
| Pelanggan: pesan, bayar, pantau, riwayat (F-02..F-06)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('pesanan/baru', [PesananController::class, 'create'])->name('pesanan.create');
    Route::post('pesanan/ringkasan', [PesananController::class, 'ringkasan'])->name('pesanan.ringkasan');
    Route::get('pesanan/ringkasan', [PesananController::class, 'tampilRingkasan'])->name('pesanan.ringkasan.tampil');

    Route::resource('pesanan', PesananController::class)->except(['create']);

    Route::post('pesanan/{pesanan}/bayar', [PesananController::class, 'bayar'])->name('pesanan.bayar');
    Route::post('pesanan/{pesanan}/pesan', [PesananController::class, 'kirimPesan'])->name('pesanan.pesan');
    Route::post('pesanan/{pesanan}/minta-dokumentasi', [PesananController::class, 'mintaDokumentasi'])->name('pesanan.minta-dokumentasi');
});

/*
|--------------------------------------------------------------------------
| Admin & Owner: lihat daftar dan detail pesanan
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,owner'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('pesanan', [Admin\PesananController::class, 'index'])->name('pesanan.index');
    Route::get('pesanan/{pesanan}', [Admin\PesananController::class, 'show'])->name('pesanan.show')->whereNumber('pesanan');
});

/*
|--------------------------------------------------------------------------
| Admin: kelola produk, kategori, pelanggan, pesanan, pembayaran
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('kategori', Admin\KategoriController::class)->parameters(['kategori' => 'kategori']);
    Route::resource('produk', Admin\ProdukController::class);
    Route::delete('produk-foto/{foto}', [Admin\ProdukController::class, 'hapusFoto'])->name('produk.foto.destroy');
    Route::resource('pelanggan', Admin\PelangganController::class)->parameters(['pelanggan' => 'pelanggan']);

    Route::get('pesanan/{pesanan}/edit', [Admin\PesananController::class, 'edit'])->name('pesanan.edit');
    Route::put('pesanan/{pesanan}', [Admin\PesananController::class, 'update'])->name('pesanan.update');
    Route::delete('pesanan/{pesanan}', [Admin\PesananController::class, 'destroy'])->name('pesanan.destroy');
    Route::patch('pesanan/{pesanan}/konfirmasi', [Admin\PesananController::class, 'konfirmasi'])->name('pesanan.konfirmasi');
    Route::patch('pesanan/{pesanan}/status', [Admin\PesananController::class, 'status'])->name('pesanan.status');
    Route::post('pesanan/{pesanan}/pesan', [Admin\PesananController::class, 'pesan'])->name('pesanan.pesan');
    Route::post('pesanan/{pesanan}/dokumentasi', [Admin\PesananController::class, 'dokumentasi'])->name('pesanan.dokumentasi');

    Route::get('pembayaran', [Admin\PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::patch('pembayaran/{pembayaran}/verifikasi', [Admin\PembayaranController::class, 'verifikasi'])->name('pembayaran.verifikasi');
    Route::patch('pembayaran/{pembayaran}/tolak', [Admin\PembayaranController::class, 'tolak'])->name('pembayaran.tolak');
});

/*
|--------------------------------------------------------------------------
| Owner: laporan & kelola akun pengelola (F-07)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('laporan', [Owner\LaporanController::class, 'index'])->name('laporan');
    Route::get('laporan/export', [Owner\LaporanController::class, 'export'])->name('laporan.export');
    Route::resource('staf', Owner\StafController::class)->parameters(['staf' => 'staf']);
});
