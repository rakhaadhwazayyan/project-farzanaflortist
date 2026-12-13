<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\PesanPesanan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\ProgresPesanan;
use App\Support\Util;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Sisi admin: konfirmasi pesanan, perkembangan pembuatan, pengiriman & dokumentasi.
 * index & show juga dapat dibuka oleh owner (hanya lihat).
 */
class PesananController extends Controller
{
    public function index(Request $request)
    {
        $query = Pesanan::with(['user', 'pembayaran', 'pembayaranTerverifikasi'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($q = trim((string) $request->q)) {
            $query->where(function ($w) use ($q) {
                $w->where('kode', 'like', "%{$q}%")
                    ->orWhere('nama_penerima', 'like', "%{$q}%")
                    ->orWhere('nama_pengirim', 'like', "%{$q}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%"));
            });
        }

        $data['dataPesanan'] = $query->paginate(10)->withQueryString();

        return view('admin.pesanan.index', $data);
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load([
            'user', 'produk', 'pembayaran',
            'progres' => fn ($q) => $q->latest()->with('user'),
            'pesan.user',
        ]);

        $linkWa = null;
        if ($pesanan->user->phone) {
            $teks = "Halo {$pesanan->user->name}, ini Farzana Florist. ";
            $teks .= "Berikut foto dokumentasi pemasangan papan bunga untuk pesanan {$pesanan->kode}.";
            if ($pesanan->foto_dokumentasi) {
                $teks .= ' Foto: '.$pesanan->foto_dokumentasi_url;
            }
            $linkWa = Util::linkWa($pesanan->user->phone, $teks);
        }

        return view('admin.pesanan.show', compact('pesanan', 'linkWa'));
    }

    public function edit(Pesanan $pesanan)
    {
        return view('pesanan.form', [
            'pesanan' => $pesanan,
            'judul' => 'Ubah Detail Pesanan '.$pesanan->kode,
            'action' => route('admin.pesanan.update', $pesanan),
            'method' => 'PUT',
            'tombol' => 'Simpan Perubahan',
            'produkList' => Produk::orderBy('nama')->get(),
            'layoutAdmin' => true,
        ]);
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'produk_id' => 'nullable|exists:produk,id',
            'jenis' => 'required|string|max:100',
            'desain' => 'required|string|max:255',
            'ukuran' => 'required|string|max:100',
            'teks_ucapan' => 'required|string|max:500',
            'nama_pengirim' => 'required|string|max:150',
            'nama_penerima' => 'required|string|max:150',
            'telepon_penerima' => 'nullable|string|max:25',
            'alamat_pengiriman' => 'required|string|max:500',
            'tanggal_acara' => 'required|date',
            'jam_kirim' => 'nullable|date_format:H:i',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $data['nama_produk'] = ! empty($data['produk_id'])
            ? Produk::find($data['produk_id'])->nama
            : 'Papan Bunga Custom';

        $pesanan->update($data);

        $this->catat($pesanan, 'Admin memperbarui detail pesanan setelah dikonfirmasi dengan pelanggan.');
        $this->notifPelanggan($pesanan, 'Detail pesanan diperbarui', 'Admin memperbarui detail pesanan '.$pesanan->kode.'.');

        return redirect()->route('admin.pesanan.show', $pesanan)->with('success', 'Detail pesanan diperbarui.');
    }

    /** Tahap 1: admin memastikan model & detail, menetapkan harga final. */
    public function konfirmasi(Request $request, Pesanan $pesanan)
    {
        if ($pesanan->status !== 'menunggu_konfirmasi') {
            return back()->with('error', 'Pesanan ini sudah diproses sebelumnya.');
        }

        $data = $request->validate([
            'aksi' => 'required|in:terima,tolak',
            'total' => 'required_if:aksi,terima|nullable|integer|min:1',
            'catatan_admin' => 'required_if:aksi,tolak|nullable|string|max:1000',
        ]);

        if ($data['aksi'] === 'terima') {
            $pesanan->update([
                'status' => 'dikonfirmasi',
                'total' => $data['total'],
                'catatan_admin' => $data['catatan_admin'] ?? null,
            ]);

            $this->catat($pesanan, 'Model & detail pesanan dikonfirmasi. Total biaya '.Util::rupiah($pesanan->total)
                .'. Silakan bayar DP '.config('farzana.dp_persen').'% ('.Util::rupiah($pesanan->jumlahDp()).') atau bayar penuh.');
            $this->notifPelanggan($pesanan, 'Pesanan dikonfirmasi', 'Pesanan '.$pesanan->kode.' dikonfirmasi. Silakan lakukan pembayaran DP atau pembayaran penuh.');

            return back()->with('success', 'Pesanan dikonfirmasi. Pelanggan diminta melakukan pembayaran.');
        }

        $pesanan->update(['status' => 'dibatalkan', 'catatan_admin' => $data['catatan_admin']]);
        $this->catat($pesanan, 'Pesanan tidak dapat diproses: '.$data['catatan_admin']);
        $this->notifPelanggan($pesanan, 'Pesanan tidak dapat diproses', 'Pesanan '.$pesanan->kode.' dibatalkan. Alasan: '.$data['catatan_admin']);

        return back()->with('success', 'Pesanan dibatalkan dan pelanggan diberi tahu.');
    }

    /** Tahap 2 & 3: perbarui perkembangan pembuatan, pengiriman, penyelesaian. */
    public function status(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'status' => 'required|in:diproses,dikirim,selesai,dibatalkan',
            'keterangan' => 'nullable|string|max:1000',
            'foto' => 'nullable|image|max:4096',
        ]);

        if (in_array($pesanan->status, ['menunggu_konfirmasi', 'dibatalkan'], true)) {
            return back()->with('error', 'Pesanan belum dikonfirmasi atau sudah dibatalkan.');
        }

        if ($data['status'] !== 'dibatalkan' && $pesanan->terbayar <= 0) {
            return back()->with('error', 'Pembayaran (DP/penuh) belum terverifikasi. Verifikasi pembayaran terlebih dahulu.');
        }

        $foto = $request->hasFile('foto') ? $request->file('foto')->store('progres', 'public') : null;
        $pesanan->update(['status' => $data['status']]);

        $keterangan = $data['keterangan'] ?: match ($data['status']) {
            'diproses' => 'Papan bunga sedang dalam proses pembuatan.',
            'dikirim' => 'Papan bunga sedang dikirim dan dipasang di lokasi acara.',
            'selesai' => 'Pesanan selesai. Terima kasih telah mempercayakan pesanan kepada Farzana Florist.',
            default => 'Pesanan dibatalkan.',
        };

        $this->catat($pesanan, $keterangan, $foto);
        $this->notifPelanggan($pesanan, 'Status pesanan: '.$pesanan->status_label, $keterangan);

        return back()->with('success', 'Perkembangan pesanan diperbarui dan pelanggan telah diberi notifikasi.');
    }

    /** Admin membalas pertanyaan pelanggan mengenai progres. */
    public function pesan(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate(['isi' => 'required|string|max:1000']);

        PesanPesanan::create(['pesanan_id' => $pesanan->id, 'user_id' => auth()->id(), 'isi' => $data['isi']]);
        $this->notifPelanggan($pesanan, 'Balasan dari admin', str($data['isi'])->limit(100));

        return back()->with('success', 'Balasan terkirim.');
    }

    /** Admin mengunggah foto dokumentasi pemasangan (bukti penyelesaian). */
    public function dokumentasi(Request $request, Pesanan $pesanan)
    {
        $request->validate(['foto' => 'required|image|max:6144']);

        if ($pesanan->foto_dokumentasi && ! str_starts_with($pesanan->foto_dokumentasi, 'img/')) {
            Storage::disk('public')->delete($pesanan->foto_dokumentasi);
        }

        $path = $request->file('foto')->store('dokumentasi', 'public');
        $pesanan->update(['foto_dokumentasi' => $path]);

        $this->catat($pesanan, 'Foto dokumentasi pemasangan papan bunga telah tersedia.', $path);
        $this->notifPelanggan($pesanan, 'Foto dokumentasi tersedia', 'Foto dokumentasi pemasangan pesanan '.$pesanan->kode.' sudah dapat dilihat.');

        return back()->with('success', 'Foto dokumentasi diunggah. Anda juga dapat mengirimkannya lewat WhatsApp.');
    }

    public function destroy(Pesanan $pesanan)
    {
        $pesanan->delete();

        return redirect()->route('admin.pesanan.index')->with('success', 'Pesanan berhasil dihapus.');
    }

    protected function catat(Pesanan $pesanan, string $keterangan, ?string $foto = null): void
    {
        ProgresPesanan::create([
            'pesanan_id' => $pesanan->id,
            'user_id' => auth()->id(),
            'status' => $pesanan->status,
            'keterangan' => $keterangan,
            'foto' => $foto,
        ]);
    }

    protected function notifPelanggan(Pesanan $pesanan, string $judul, string $isi): void
    {
        Notifikasi::kirim($pesanan->user_id, $judul, $isi, $pesanan->id, route('pesanan.show', $pesanan));
    }
}
