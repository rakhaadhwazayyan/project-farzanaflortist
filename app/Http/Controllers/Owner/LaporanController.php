<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/** F-07: Laporan pesanan & perkembangan usaha untuk owner. */
class LaporanController extends Controller
{
    protected function periode(Request $request): array
    {
        $mulai = $request->filled('dari') ? Carbon::parse($request->dari)->startOfDay() : now()->subMonths(2)->startOfMonth();
        $akhir = $request->filled('sampai') ? Carbon::parse($request->sampai)->endOfDay() : now()->endOfDay();

        if ($akhir->lt($mulai)) {
            [$mulai, $akhir] = [$akhir->copy()->startOfDay(), $mulai->copy()->endOfDay()];
        }

        return [$mulai, $akhir];
    }

    protected function ambilPesanan(Carbon $mulai, Carbon $akhir)
    {
        return Pesanan::with(['user', 'produk.kategori', 'pembayaranTerverifikasi'])
            ->whereBetween('created_at', [$mulai, $akhir])
            ->orderBy('created_at')
            ->get();
    }

    protected function statistik($pesanan, Carbon $mulai, Carbon $akhir): array
    {
        $aktif = $pesanan->where('status', '!=', 'dibatalkan');
        $ditagih = $pesanan->whereIn('status', ['dikonfirmasi', 'diproses', 'dikirim', 'selesai']);

        return [
            'jumlah' => $pesanan->count(),
            'selesai' => $pesanan->where('status', 'selesai')->count(),
            'dibatalkan' => $pesanan->where('status', 'dibatalkan')->count(),
            'nilai' => (int) $aktif->sum('total'),
            'pendapatan' => (int) Pembayaran::where('status', 'terverifikasi')
                ->whereBetween('diverifikasi_at', [$mulai, $akhir])->sum('jumlah'),
            'piutang' => (int) $ditagih->sum(fn ($p) => $p->sisa),
        ];
    }

    protected function persen(int|float $sekarang, int|float $sebelumnya): ?float
    {
        if ($sebelumnya == 0) {
            return null;
        }

        return round(($sekarang - $sebelumnya) / $sebelumnya * 100, 1);
    }

    public function index(Request $request)
    {
        [$mulai, $akhir] = $this->periode($request);

        $pesanan = $this->ambilPesanan($mulai, $akhir);
        $stat = $this->statistik($pesanan, $mulai, $akhir);

        // periode pembanding (panjang sama, tepat sebelum periode ini)
        $panjang = (int) ceil($mulai->diffInDays($akhir));
        $prevAkhir = $mulai->copy()->subSecond();
        $prevMulai = $mulai->copy()->subDays($panjang);
        $statLalu = $this->statistik($this->ambilPesanan($prevMulai, $prevAkhir), $prevMulai, $prevAkhir);

        $pertumbuhan = [
            'jumlah' => $this->persen($stat['jumlah'], $statLalu['jumlah']),
            'pendapatan' => $this->persen($stat['pendapatan'], $statLalu['pendapatan']),
            'nilai' => $this->persen($stat['nilai'], $statLalu['nilai']),
        ];

        // Tren bulanan
        $pembayaran = Pembayaran::where('status', 'terverifikasi')
            ->whereBetween('diverifikasi_at', [$mulai, $akhir])->get()
            ->groupBy(fn ($b) => $b->diverifikasi_at->format('Y-m'));
        $perBulanPesanan = $pesanan->groupBy(fn ($p) => $p->created_at->format('Y-m'));

        $bulanan = [];
        for ($m = $mulai->copy()->startOfMonth(); $m->lte($akhir); $m->addMonth()) {
            $kunci = $m->format('Y-m');
            $bulanan[] = [
                'label' => $m->translatedFormat('M Y'),
                'pesanan' => ($perBulanPesanan[$kunci] ?? collect())->count(),
                'pendapatan' => (int) ($pembayaran[$kunci] ?? collect())->sum('jumlah'),
            ];
        }

        $perStatus = [];
        foreach (Pesanan::STATUS as $kode => $info) {
            $perStatus[] = ['kode' => $kode, 'label' => $info[0], 'badge' => $info[1], 'jumlah' => $pesanan->where('status', $kode)->count()];
        }

        $perKategori = $pesanan->groupBy(fn ($p) => $p->produk?->kategori?->nama ?? 'Custom / Lainnya')
            ->map(fn ($g, $nama) => [
                'nama' => $nama,
                'jumlah' => $g->count(),
                'nilai' => (int) $g->where('status', '!=', 'dibatalkan')->sum('total'),
            ])->sortByDesc('jumlah')->values();

        $produkTerlaris = $pesanan->where('status', '!=', 'dibatalkan')->groupBy('nama_produk')
            ->map(fn ($g, $nama) => [
                'nama' => $nama,
                'jumlah' => $g->count(),
                'nilai' => (int) $g->sum('total'),
            ])->sortByDesc('jumlah')->take(5)->values();

        $pelangganTeratas = $pesanan->where('status', '!=', 'dibatalkan')->groupBy('user_id')
            ->map(fn ($g) => [
                'nama' => $g->first()->user->name,
                'jumlah' => $g->count(),
                'nilai' => (int) $g->sum('total'),
            ])->sortByDesc('nilai')->take(5)->values();

        $terbaru = $pesanan->sortByDesc('created_at')->take(10)->values();

        return view('owner.laporan.index', compact(
            'mulai', 'akhir', 'stat', 'statLalu', 'pertumbuhan', 'bulanan',
            'perStatus', 'perKategori', 'produkTerlaris', 'pelangganTeratas', 'terbaru'
        ));
    }

    public function export(Request $request)
    {
        [$mulai, $akhir] = $this->periode($request);
        $pesanan = $this->ambilPesanan($mulai, $akhir);
        $nama = 'laporan-pesanan-'.$mulai->format('Ymd').'-'.$akhir->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($pesanan) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar terbaca benar di Excel
            fputcsv($out, ['Kode', 'Tanggal Pesan', 'Pelanggan', 'Produk', 'Jenis', 'Ukuran', 'Tanggal Acara', 'Status', 'Total', 'Terbayar', 'Sisa Tagihan']);

            foreach ($pesanan as $p) {
                fputcsv($out, [
                    $p->kode,
                    $p->created_at->format('Y-m-d'),
                    $p->user->name,
                    $p->nama_produk,
                    $p->jenis,
                    $p->ukuran,
                    $p->tanggal_acara->format('Y-m-d'),
                    $p->status_label,
                    $p->total,
                    $p->terbayar,
                    $p->status === 'dibatalkan' ? 0 : $p->sisa,
                ]);
            }

            fclose($out);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
