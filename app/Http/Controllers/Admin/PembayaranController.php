<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Pembayaran;
use App\Models\ProgresPesanan;
use App\Support\Util;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'menunggu');

        $query = Pembayaran::with('pesanan.user')->latest();
        if ($status !== 'semua') {
            $query->where('status', $status);
        }

        return view('admin.pembayaran.index', [
            'dataPembayaran' => $query->paginate(10)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function verifikasi(Pembayaran $pembayaran)
    {
        if ($pembayaran->status !== 'menunggu') {
            return back()->with('error', 'Pembayaran ini sudah diperiksa.');
        }

        $pembayaran->update(['status' => 'terverifikasi', 'diverifikasi_at' => now(), 'catatan_admin' => null]);

        $pesanan = $pembayaran->pesanan->fresh(['pembayaranTerverifikasi']);
        $keterangan = $pembayaran->tipe_label.' sebesar '.Util::rupiah($pembayaran->jumlah).' telah diverifikasi.';

        if ($pesanan->status === 'dikonfirmasi') {
            $pesanan->update(['status' => 'diproses']);
            $keterangan .= ' Papan bunga Anda mulai dibuat.';
        }

        if ($pesanan->lunas) {
            $keterangan .= ' Pesanan sudah lunas.';
        }

        ProgresPesanan::create([
            'pesanan_id' => $pesanan->id,
            'user_id' => auth()->id(),
            'status' => $pesanan->status,
            'keterangan' => $keterangan,
        ]);

        Notifikasi::kirim($pesanan->user_id, 'Pembayaran terverifikasi', $keterangan, $pesanan->id, route('pesanan.show', $pesanan));

        return back()->with('success', 'Pembayaran diverifikasi.');
    }

    public function tolak(Request $request, Pembayaran $pembayaran)
    {
        $data = $request->validate(['catatan_admin' => 'required|string|max:500']);

        if ($pembayaran->status !== 'menunggu') {
            return back()->with('error', 'Pembayaran ini sudah diperiksa.');
        }

        $pembayaran->update(['status' => 'ditolak', 'catatan_admin' => $data['catatan_admin']]);

        $pesanan = $pembayaran->pesanan;
        Notifikasi::kirim(
            $pesanan->user_id,
            'Bukti pembayaran ditolak',
            'Bukti pembayaran '.$pesanan->kode.' ditolak: '.$data['catatan_admin'].'. Silakan unggah ulang.',
            $pesanan->id,
            route('pesanan.show', $pesanan)
        );

        return back()->with('success', 'Pembayaran ditolak dan pelanggan diberi tahu.');
    }
}
