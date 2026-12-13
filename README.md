# Farzana Florist — Web Pemesanan Papan Bunga Custom

Aplikasi Laravel 13 (struktur & gaya kode mengikuti proyek `laravel-13`) dengan tampilan toko
bergaya **ShopHub** (Bootstrap 5) dan panel admin/owner memakai **Volt** (seperti pada `laravel-13`).
Palet warna: `#FAF7F0` `#FFC03C` `#493B32` `#A68B72` `#FFFFFF`.

## Menjalankan

```bash
composer install
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Database bawaan: SQLite (`database/database.sqlite`, sudah disiapkan kosong). Untuk MySQL ubah `DB_*` di `.env`.
Tidak perlu `npm` — Bootstrap, Bootstrap Icons, dan Chart.js dimuat dari CDN (butuh internet saat dibuka).

## Akun contoh (kata sandi: `password`)

| Peran | Email |
|---|---|
| Owner | owner@farzana.test |
| Admin | admin@farzana.test |
| Pelanggan | customer@farzana.test, siti@farzana.test, riaumakmur@farzana.test |

Ubah nomor WhatsApp, rekening, DP (%), daftar jenis & ukuran di `config/farzana.php`
(atau `FARZANA_WA` di `.env`).

## Peran & CRUD

| Peran | Yang dapat dilakukan |
|---|---|
| **Pelanggan** | Daftar/masuk, lihat katalog/galeri, **CRUD pesanan** (buat, lihat, ubah & hapus selama belum dikonfirmasi), bayar & unggah bukti, tanya progres, minta foto dokumentasi, riwayat, notifikasi, ubah profil |
| **Admin** | **CRUD produk** (+ galeri foto), **CRUD kategori**, **CRUD pelanggan**, kelola pesanan (konfirmasi, ubah detail, perbarui progres, hapus), verifikasi pembayaran, balas pesan pelanggan, unggah foto dokumentasi + tombol kirim WhatsApp |
| **Owner** | Laporan pesanan & perkembangan usaha (filter periode, grafik, pembanding periode sebelumnya, ekspor CSV, cetak), **CRUD akun admin/owner**, lihat data pesanan (read-only) |

## Alur bisnis

1. **Konfirmasi & pembayaran** — pelanggan mengisi formulir → ringkasan → kirim (status *Menunggu Konfirmasi*).
   Admin memastikan model/detail, menetapkan total (*Menunggu Pembayaran*). Pelanggan membayar **DP (50%)** atau **penuh**
   dan mengunggah bukti; admin memverifikasi → otomatis *Sedang Dibuat*. Sisa dilunasi lewat *Pelunasan*.
2. **Membuat papan bunga** — pelanggan bertanya lewat kolom pesan di detail pesanan; admin membalas dan
   memperbarui progres (keterangan + foto opsional). Pelanggan dapat notifikasi tiap perubahan.
3. **Pengiriman & pemasangan** — admin set *Dikirim & Dipasang*; pelanggan menekan **Minta Foto Dokumentasi**;
   admin mengunggah foto dan mengirimnya lewat tombol **Kirim ke WhatsApp**, lalu set *Selesai*.

## Pemetaan fitur → kode

| Fitur | Lokasi |
|---|---|
| F-01 Katalog & informasi (A1–A4) | `StoreController`, `resources/views/store/*` |
| F-02 Pemesanan & konfirmasi (B1–B3) | `PesananController`, `pesanan/form|ringkasan|show` |
| F-03 Pembayaran & verifikasi (B4) | `PesananController@bayar`, `Admin\PembayaranController` |
| F-04 Pemantauan perkembangan (C1–C2) | `pesanan/show`, `_timeline`, `_chat`, `Admin\PesananController@status` |
| F-05 Riwayat pemesanan (C3) | `PesananController@index`, `pesanan/index` |
| F-06 Notifikasi (C4) | `Notifikasi` model, `NotifikasiController`, ikon lonceng |
| F-07 Laporan (owner) | `Owner\LaporanController`, `owner/laporan/index` |

## Catatan

- Foto contoh berupa ilustrasi SVG di `public/img/`. Foto unggahan disimpan di `storage/app/public` (butuh `storage:link`).
- Pengiriman WhatsApp memakai tautan `wa.me` (tanpa API) sehingga admin melampirkan foto secara manual di chat.
- Jalankan `php artisan test` untuk pengujian dasar.
