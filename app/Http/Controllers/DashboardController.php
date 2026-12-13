<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isOwner()) {
            return redirect()->route('owner.laporan');
        }

        if ($user->isCustomer()) {
            return redirect()->route('pesanan.index');
        }

        $ringkasan = [
            'perlu_konfirmasi' => Pesanan::where('status', 'menunggu_konfirmasi')->count(),
            'verifikasi_bayar' => Pembayaran::where('status', 'menunggu')->count(),
            'diproses' => Pesanan::where('status', 'diproses')->count(),
            'siap_kirim' => Pesanan::where('status', 'dikirim')->count(),
            'minta_dokumentasi' => Pesanan::whereNotNull('dokumentasi_diminta_at')->whereNull('foto_dokumentasi')->count(),
            'pelanggan' => User::where('role', 'customer')->count(),
        ];

        $terbaru = Pesanan::with(['user', 'pembayaranTerverifikasi', 'pembayaran'])->latest()->take(8)->get();
        $jadwal = Pesanan::with('user')
            ->whereIn('status', ['dikonfirmasi', 'diproses', 'dikirim'])
            ->whereDate('tanggal_acara', '>=', now()->toDateString())
            ->orderBy('tanggal_acara')->take(6)->get();

        return view('admin.dashboard', compact('ringkasan', 'terbaru', 'jadwal'));
    }
}
