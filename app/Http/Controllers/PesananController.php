<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\Pembayaran;
use App\Models\PesanPesanan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\ProgresPesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Sisi pelanggan: ID-B1..B4 (pesan & bayar), ID-C1..C3 (pantau & riwayat).
 */
class PesananController extends Controller
{
    protected function rules(): array
    {
        return [
            'produk_id' => 'nullable|exists:produk,id',
            'jenis' => 'required|string|max:100',
            'desain' => 'required|string|max:255',
            'ukuran' => 'required|string|max:100',
            'teks_ucapan' => 'required|string|max:500',
            'nama_pengirim' => 'required|string|max:150',
            'nama_penerima' => 'required|string|max:150',
            'telepon_penerima' => 'nullable|string|max:25',
            'alamat_pengiriman' => 'required|string|max:500',
            'tanggal_acara' => 'required|date|after_or_equal:today',
            'jam_kirim' => 'nullable|date_format:H:i',
            'catatan' => 'nullable|string|max:1000',
        ];
    }

    protected function milikSaya(Pesanan $pesanan): void
    {
        abort_unless($pesanan->user_id === auth()->id(), 403);
    }

    /** ID-C3: riwayat pemesanan */
    public function index(Request $request)
    {
        $query = auth()->user()->pesanan()->with(['pembayaranTerverifikasi', 'pembayaran'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pesanan = $query->paginate(8)->withQueryString();

        return view('pesanan.index', compact('pesanan'));
    }

    /** ID-B1: formulir pemesanan */
    public function create(Request $request)
    {
        // jika datang dari tombol "Pesan Model Ini", abaikan draf lama
        $draft = $request->filled('produk') ? [] : session('draft_pesanan', []);
        $pesanan = new Pesanan($draft);

        if (empty($draft) && $request->filled('produk')) {
            $produk = Produk::aktif()->find($request->produk);
            if ($produk) {
                $pesanan->fill([
                    'produk_id' => $produk->id,
                    'jenis' => $produk->jenis,
                    'desain' => $produk->desain,
                    'ukuran' => $produk->ukuran,
                ]);
            }
        }

        if (! $pesanan->nama_pengirim) {
            $pesanan->nama_pengirim = auth()->user()->name;
        }
        if (! $pesanan->alamat_pengiriman) {
            $pesanan->alamat_pengiriman = auth()->user()->alamat;
        }

        return view('pesanan.form', [
            'pesanan' => $pesanan,
            'judul' => 'Pesan Papan Bunga Custom',
            'action' => route('pesanan.ringkasan'),
            'method' => 'POST',
            'tombol' => 'Lihat Ringkasan Pesanan',
            'produkList' => Produk::aktif()->orderBy('nama')->get(),
        ]);
    }

    /** ID-B2: simpan draf ke sesi, lalu tampilkan ringkasan */
    public function ringkasan(Request $request)
    {
        $data = $request->validate($this->rules());
        session(['draft_pesanan' => $data]);

        return redirect()->route('pesanan.ringkasan.tampil');
    }

    public function tampilRingkasan()
    {
        $draft = session('draft_pesanan');

        if (! $draft) {
            return redirect()->route('pesanan.create');
        }

        $produk = ! empty($draft['produk_id']) ? Produk::find($draft['produk_id']) : null;

        return view('pesanan.ringkasan', ['draft' => $draft, 'produk' => $produk]);
    }

    /** ID-B3: konfirmasi & kirim pesanan */
    public function store(Request $request)
    {
        $draft = session('draft_pesanan');

        if (! $draft) {
            return redirect()->route('pesanan.create')->with('error', 'Data pesanan tidak ditemukan. Silakan isi formulir kembali.');
        }

        $data = Validator::make($draft, $this->rules())->validate();
        $produk = ! empty($data['produk_id']) ? Produk::find($data['produk_id']) : null;
        $harga = $produk?->harga ?? 0;

        $pesanan = Pesanan::create($data + [
            'kode' => Pesanan::buatKode(),
            'user_id' => auth()->id(),
            'nama_produk' => $produk?->nama ?? 'Papan Bunga Custom',
            'harga' => $harga,
            'total' => $harga,
            'status' => 'menunggu_konfirmasi',
        ]);

        ProgresPesanan::create([
            'pesanan_id' => $pesanan->id,
            'user_id' => auth()->id(),
            'status' => 'menunggu_konfirmasi',
            'keterangan' => 'Pesanan diterima. Admin akan memeriksa model dan detail pesanan Anda.',
        ]);

        Notifikasi::keAdmin(
            'Pesanan baru ' . $pesanan->kode,
            auth()->user()->name . ' mengirim pesanan baru. Mohon konfirmasi model dan detail pesanan.',
            $pesanan->id,
            route('admin.pesanan.show', $pesanan)
        );

        session()->forget('draft_pesanan');

        return redirect()->route('pesanan.show', $pesanan)->with('pesanan_baru', true);
    }

    /** ID-C1 & ID-C2: detail & status pesanan */
    public function show(Pesanan $pesanan)
    {
        $this->milikSaya($pesanan);

        $pesanan->load(['produk', 'pembayaran', 'progres' => fn($q) => $q->latest(), 'pesan.user']);

        return view('pesanan.show', compact('pesanan'));
    }

    public function edit(Pesanan $pesanan)
    {
        $this->milikSaya($pesanan);

        if (! $pesanan->bisaDiubahPelanggan()) {
            return redirect()->route('pesanan.show', $pesanan)
                ->with('error', 'Pesanan sudah dikonfirmasi admin dan tidak dapat diubah. Hubungi admin melalui kolom pesan.');
        }

        return view('pesanan.form', [
            'pesanan' => $pesanan,
            'judul' => 'Ubah Pesanan ' . $pesanan->kode,
            'action' => route('pesanan.update', $pesanan),
            'method' => 'PUT',
            'tombol' => 'Simpan Perubahan',
            'produkList' => Produk::aktif()->orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        $this->milikSaya($pesanan);
        abort_unless($pesanan->bisaDiubahPelanggan(), 403, 'Pesanan tidak dapat diubah.');

        $data = $request->validate($this->rules());

        if (! empty($data['produk_id'])) {
            $produk = Produk::find($data['produk_id']);
            $data['nama_produk'] = $produk->nama;
            $data['harga'] = $produk->harga;
            $data['total'] = $produk->harga;
        } else {
            $data['nama_produk'] = 'Papan Bunga Custom';
        }

        $pesanan->update($data);

        ProgresPesanan::create([
            'pesanan_id' => $pesanan->id,
            'user_id' => auth()->id(),
            'status' => $pesanan->status,
            'keterangan' => 'Pelanggan memperbarui detail pesanan.',
        ]);

        Notifikasi::keAdmin(
            'Pesanan ' . $pesanan->kode . ' diperbarui',
            'Pelanggan mengubah detail pesanan sebelum dikonfirmasi.',
            $pesanan->id,
            route('admin.pesanan.show', $pesanan)
        );

        return redirect()->route('pesanan.show', $pesanan)->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function destroy(Pesanan $pesanan)
    {
        $this->milikSaya($pesanan);

        if (! $pesanan->bisaDiubahPelanggan()) {
            return back()->with('error', 'Pesanan yang sudah dikonfirmasi tidak dapat dihapus. Silakan hubungi admin untuk pembatalan.');
        }

        $pesanan->delete();

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil dihapus.');
    }

    /** ID-B4: unggah bukti pembayaran */
    public function bayar(Request $request, Pesanan $pesanan)
    {
        $this->milikSaya($pesanan);

        if (! $pesanan->bisaBayar()) {
            return back()->with('error', 'Pesanan ini belum dapat dibayar atau sudah lunas.');
        }

        if ($pesanan->adaMenungguVerifikasi()) {
            return back()->with('error', 'Masih ada pembayaran yang menunggu verifikasi admin.');
        }

        $data = $request->validate([
            'tipe' => 'required|in:dp,penuh,pelunasan',
            'bank_pengirim' => 'nullable|string|max:100',
            'bukti' => 'required|image|max:4096',
        ]);

        $belumAdaPembayaran = $pesanan->terbayar <= 0;

        if ($belumAdaPembayaran && $data['tipe'] === 'pelunasan') {
            return back()->with('error', 'Pilih DP atau pembayaran penuh untuk pembayaran pertama.');
        }
        if (! $belumAdaPembayaran && $data['tipe'] !== 'pelunasan') {
            return back()->with('error', 'DP sudah terverifikasi. Silakan lakukan pelunasan.');
        }

        $jumlah = match ($data['tipe']) {
            'dp' => $pesanan->jumlahDp(),
            'penuh' => (int) $pesanan->total,
            default => $pesanan->sisa,
        };

        Pembayaran::create([
            'pesanan_id' => $pesanan->id,
            'tipe' => $data['tipe'],
            'jumlah' => $jumlah,
            'bank_pengirim' => $data['bank_pengirim'] ?? null,
            'bukti' => $request->file('bukti')->store('bukti', 'public'),
        ]);

        Notifikasi::keAdmin(
            'Bukti pembayaran ' . $pesanan->kode,
            auth()->user()->name . ' mengunggah bukti pembayaran ' . Pembayaran::TIPE[$data['tipe']] . '. Mohon diverifikasi.',
            $pesanan->id,
            route('admin.pesanan.show', $pesanan)
        );

        return back()->with('success', 'Bukti pembayaran terkirim. Admin akan memeriksanya segera.');
    }

    /** Pelanggan bertanya status / berkomunikasi dengan admin */
    public function kirimPesan(Request $request, Pesanan $pesanan)
    {
        $this->milikSaya($pesanan);

        $data = $request->validate(['isi' => 'required|string|max:1000']);

        PesanPesanan::create([
            'pesanan_id' => $pesanan->id,
            'user_id' => auth()->id(),
            'isi' => $data['isi'],
        ]);

        Notifikasi::keAdmin(
            'Pesan baru pada ' . $pesanan->kode,
            auth()->user()->name . ': ' . str($data['isi'])->limit(80),
            $pesanan->id,
            route('admin.pesanan.show', $pesanan)
        );

        return back()->with('success', 'Pesan terkirim ke admin.');
    }

    /** Pelanggan meminta foto dokumentasi setelah pemasangan */
    public function mintaDokumentasi(Pesanan $pesanan)
    {
        $this->milikSaya($pesanan);

        if (! in_array($pesanan->status, ['dikirim', 'selesai'], true)) {
            return back()->with('error', 'Foto dokumentasi dapat diminta setelah papan bunga dikirim dan dipasang.');
        }

        if ($pesanan->foto_dokumentasi) {
            return back()->with('error', 'Foto dokumentasi sudah tersedia.');
        }

        $pesanan->update(['dokumentasi_diminta_at' => now()]);

        Notifikasi::keAdmin(
            'Permintaan foto dokumentasi ' . $pesanan->kode,
            auth()->user()->name . ' meminta foto dokumentasi pemasangan sebagai bukti penyelesaian.',
            $pesanan->id,
            route('admin.pesanan.show', $pesanan)
        );

        return back()->with('success', 'Permintaan foto dokumentasi terkirim ke admin.');
    }
}
