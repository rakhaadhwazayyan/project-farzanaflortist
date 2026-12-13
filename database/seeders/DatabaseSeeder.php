<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Notifikasi;
use App\Models\Pembayaran;
use App\Models\PesanPesanan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\ProdukFoto;
use App\Models\ProgresPesanan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---------- Pengguna (kata sandi: password) ----------
        $owner = User::create(['name' => 'Farzana (Owner)', 'email' => 'owner@farzana.test', 'phone' => '081200000001', 'role' => 'owner', 'password' => 'password']);
        $admin = User::create(['name' => 'Admin Farzana', 'email' => 'admin@farzana.test', 'phone' => '081200000002', 'role' => 'admin', 'password' => 'password']);
        $pelanggan = [
            User::create(['name' => 'Budi Santoso', 'email' => 'customer@farzana.test', 'phone' => '081311110001', 'alamat' => 'Jl. Sudirman No. 10, Pekanbaru', 'role' => 'customer', 'password' => 'password']),
            User::create(['name' => 'Siti Aisyah', 'email' => 'siti@farzana.test', 'phone' => '081311110002', 'alamat' => 'Jl. Arifin Ahmad No. 22, Pekanbaru', 'role' => 'customer', 'password' => 'password']),
            User::create(['name' => 'PT Riau Makmur', 'email' => 'riaumakmur@farzana.test', 'phone' => '081311110003', 'alamat' => 'Jl. Soekarno Hatta No. 5, Pekanbaru', 'role' => 'customer', 'password' => 'password']),
        ];

        // ---------- Kategori (kebutuhan acara) ----------
        $kat = [];
        foreach ([
            'Pernikahan' => 'Papan bunga ucapan selamat menikah.',
            'Duka Cita' => 'Papan bunga turut berduka cita.',
            'Ulang Tahun & Syukuran' => 'Ucapan ulang tahun dan syukuran.',
            'Pembukaan Usaha' => 'Grand opening toko, kantor, atau cabang baru.',
            'Wisuda & Prestasi' => 'Ucapan wisuda, kelulusan, dan prestasi.',
            'Ucapan Selamat' => 'Ucapan selamat & sukses untuk berbagai momen.',
        ] as $nama => $desk) {
            $kat[$nama] = Kategori::create(['nama' => $nama, 'slug' => Str::slug($nama), 'deskripsi' => $desk]);
        }

        // ---------- Produk ----------
        $daftar = [
            ['p1', 'Pernikahan', 'Happy Wedding Pink Blush', 'Papan Bunga Premium (Styrofoam)', 'Mawar pink & putih, bingkai emas', 'Standar (2 x 1,5 m)', 850000],
            ['p2', 'Duka Cita', 'Turut Berduka Cita Putih', 'Papan Bunga Standar', 'Krisan putih & lili, nuansa putih', 'Standar (2 x 1,5 m)', 650000],
            ['p3', 'Ulang Tahun & Syukuran', 'Birthday Sunshine', 'Papan Bunga Standar', 'Bunga kuning-oranye ceria', 'Kecil (1 x 1,5 m)', 450000],
            ['p4', 'Pembukaan Usaha', 'Grand Opening Red Gold', 'Papan Bunga Premium (Styrofoam)', 'Mawar merah, aksen emas', 'Besar (2,5 x 2 m)', 1250000],
            ['p5', 'Wisuda & Prestasi', 'Wisuda Blue Hydrangea', 'Papan Bunga Akrilik', 'Hydrangea biru & aksen kuning', 'Standar (2 x 1,5 m)', 950000],
            ['p6', 'Ucapan Selamat', 'Congrats Lavender', 'Papan Bunga Mini', 'Bunga ungu lembut & pink', 'Kecil (1 x 1,5 m)', 400000],
            ['p7', 'Pernikahan', 'Selamat Menikah Classic', 'Papan Bunga Standar', 'Mawar putih & pink klasik', 'Besar (2,5 x 2 m)', 1100000],
            ['p8', 'Duka Cita', 'Turut Berduka Cita Premium', 'Papan Bunga Premium (Styrofoam)', 'Lili putih & anggrek, bingkai cokelat', 'Jumbo (3 x 2 m)', 1500000],
        ];

        $produk = [];
        foreach ($daftar as [$kode, $kategori, $nama, $jenis, $desain, $ukuran, $harga]) {
            $p = Produk::create([
                'kategori_id' => $kat[$kategori]->id,
                'nama' => $nama,
                'slug' => Str::slug($nama),
                'jenis' => $jenis,
                'desain' => $desain,
                'ukuran' => $ukuran,
                'harga' => $harga,
                'deskripsi' => "{$nama}: {$desain}. Cocok untuk kebutuhan {$kategori}. Teks ucapan dan nama pengirim dapat disesuaikan.",
                'foto' => "img/produk/{$kode}-a.svg",
                'aktif' => true,
            ]);
            foreach (['a', 'b', 'c'] as $v) {
                ProdukFoto::create(['produk_id' => $p->id, 'path' => "img/produk/{$kode}-{$v}.svg", 'keterangan' => $nama]);
            }
            $produk[] = $p;
        }

        // ---------- Contoh pesanan (tersebar beberapa bulan untuk laporan) ----------
        // [hari lalu, indeks pelanggan, indeks produk, status, mode bayar]
        $skenario = [
            [95, 0, 0, 'selesai', 'penuh'],
            [88, 1, 3, 'selesai', 'dp+lunas'],
            [80, 2, 3, 'selesai', 'penuh'],
            [72, 0, 1, 'selesai', 'penuh'],
            [66, 1, 4, 'selesai', 'dp+lunas'],
            [58, 2, 7, 'dibatalkan', 'none'],
            [50, 0, 2, 'selesai', 'penuh'],
            [44, 1, 6, 'selesai', 'dp+lunas'],
            [35, 2, 3, 'selesai', 'penuh'],
            [27, 0, 5, 'selesai', 'penuh'],
            [20, 1, 0, 'selesai', 'dp+lunas'],
            [14, 2, 4, 'dikirim', 'dp'],
            [9, 0, 6, 'diproses', 'dp'],
            [6, 1, 1, 'diproses', 'penuh'],
            [3, 2, 7, 'dikonfirmasi', 'none'],
            [1, 0, 2, 'menunggu_konfirmasi', 'none'],
        ];

        foreach ($skenario as $i => [$hari, $ip, $ik, $status, $bayar]) {
            $user = $pelanggan[$ip];
            $pr = $produk[$ik];
            $tgl = now()->subDays($hari)->setTime(10, 0);
            $total = $pr->harga;

            $pesanan = Pesanan::unguarded(fn () => Pesanan::create([
                'kode' => 'FF'.$tgl->format('ymd').'-'.strtoupper(Str::random(4)),
                'user_id' => $user->id,
                'produk_id' => $pr->id,
                'nama_produk' => $pr->nama,
                'jenis' => $pr->jenis,
                'desain' => $pr->desain,
                'ukuran' => $pr->ukuran,
                'teks_ucapan' => "Selamat atas acara {$pr->kategori->nama}. Semoga sukses selalu.",
                'nama_pengirim' => $user->name,
                'nama_penerima' => 'Keluarga Besar '.['Hartono', 'Wijaya', 'Siregar', 'Lubis'][$i % 4],
                'telepon_penerima' => '08121234'.str_pad((string) $i, 4, '0', STR_PAD_LEFT),
                'alamat_pengiriman' => 'Gedung Serbaguna No. '.($i + 1).', Pekanbaru',
                'tanggal_acara' => $tgl->copy()->addDays(5)->toDateString(),
                'jam_kirim' => '08:00',
                'harga' => $pr->harga,
                'total' => $total,
                'status' => $status,
                'catatan_admin' => $status === 'dibatalkan' ? 'Stok bunga untuk tanggal tersebut tidak tersedia.' : null,
                'foto_dokumentasi' => $status === 'selesai' ? "img/produk/{$daftar[$ik][0]}-b.svg" : null,
                'created_at' => $tgl,
                'updated_at' => $tgl,
            ]));

            $log = fn (string $st, string $ket, int $jam = 0) => ProgresPesanan::unguarded(fn () => ProgresPesanan::create([
                'pesanan_id' => $pesanan->id, 'user_id' => $admin->id, 'status' => $st, 'keterangan' => $ket,
                'created_at' => $tgl->copy()->addHours($jam), 'updated_at' => $tgl->copy()->addHours($jam),
            ]));

            $log('menunggu_konfirmasi', 'Pesanan diterima. Admin akan memeriksa model dan detail pesanan Anda.');

            if ($status === 'dibatalkan') {
                $log('dibatalkan', 'Pesanan tidak dapat diproses: '.$pesanan->catatan_admin, 3);
            }
            if (in_array($status, ['dikonfirmasi', 'diproses', 'dikirim', 'selesai'], true)) {
                $log('dikonfirmasi', 'Model & detail pesanan dikonfirmasi. Silakan lakukan pembayaran.', 3);
            }

            // pembayaran
            $bayarKe = function (string $tipe, int $jumlah, int $jam) use ($pesanan, $tgl) {
                Pembayaran::unguarded(fn () => Pembayaran::create([
                    'pesanan_id' => $pesanan->id, 'tipe' => $tipe, 'jumlah' => $jumlah, 'bank_pengirim' => 'BCA',
                    'bukti' => 'img/bukti-contoh.svg', 'status' => 'terverifikasi',
                    'diverifikasi_at' => $tgl->copy()->addHours($jam), 'created_at' => $tgl->copy()->addHours($jam - 1), 'updated_at' => $tgl->copy()->addHours($jam),
                ]));
            };
            $dp = (int) ceil($total * config('farzana.dp_persen') / 100);

            if ($bayar === 'penuh') {
                $bayarKe('penuh', $total, 6);
            } elseif ($bayar === 'dp') {
                $bayarKe('dp', $dp, 6);
            } elseif ($bayar === 'dp+lunas') {
                $bayarKe('dp', $dp, 6);
                $bayarKe('pelunasan', $total - $dp, 48);
            }

            if (in_array($status, ['diproses', 'dikirim', 'selesai'], true)) {
                $log('diproses', 'Pembayaran terverifikasi. Papan bunga mulai dibuat.', 7);
            }
            if (in_array($status, ['dikirim', 'selesai'], true)) {
                $log('dikirim', 'Papan bunga sedang dikirim dan dipasang di lokasi acara.', 60);
            }
            if ($status === 'selesai') {
                $log('selesai', 'Pesanan selesai. Terima kasih telah mempercayakan pesanan kepada Farzana Florist.', 70);
            }
        }

        // pesan & notifikasi contoh untuk akun demo
        $demo = Pesanan::where('user_id', $pelanggan[0]->id)->where('status', 'diproses')->first();
        if ($demo) {
            PesanPesanan::create(['pesanan_id' => $demo->id, 'user_id' => $pelanggan[0]->id, 'isi' => 'Halo, bagaimana perkembangan papan bunga saya?']);
            PesanPesanan::create(['pesanan_id' => $demo->id, 'user_id' => $admin->id, 'isi' => 'Halo Kak, saat ini rangka sudah selesai dan bunga sedang dirangkai ya.']);
            Notifikasi::kirim($pelanggan[0]->id, 'Status pesanan: Sedang Dibuat', 'Pembayaran terverifikasi. Papan bunga mulai dibuat.', $demo->id, route('pesanan.show', $demo));
        }

        $baru = Pesanan::where('status', 'menunggu_konfirmasi')->first();
        if ($baru) {
            Notifikasi::kirim($admin->id, 'Pesanan baru '.$baru->kode, 'Pesanan baru menunggu konfirmasi.', $baru->id, route('admin.pesanan.show', $baru));
        }
    }
}
