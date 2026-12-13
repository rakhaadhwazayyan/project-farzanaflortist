<?php

namespace App\Models;

use App\Support\Util;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    /** Alur status pesanan: [label untuk pelanggan, warna badge, ikon] */
    public const STATUS = [
        'menunggu_konfirmasi' => ['Menunggu Konfirmasi', 'warning', 'bi-hourglass-split'],
        'dikonfirmasi' => ['Menunggu Pembayaran', 'info', 'bi-credit-card'],
        'diproses' => ['Sedang Dibuat', 'primary', 'bi-scissors'],
        'dikirim' => ['Dikirim & Dipasang', 'secondary', 'bi-truck'],
        'selesai' => ['Selesai', 'success', 'bi-check-circle'],
        'dibatalkan' => ['Dibatalkan', 'danger', 'bi-x-circle'],
    ];

    /** Urutan tahap pada stepper (tanpa status dibatalkan). */
    public const TAHAP = ['menunggu_konfirmasi', 'dikonfirmasi', 'diproses', 'dikirim', 'selesai'];

    protected $fillable = [
        'kode', 'user_id', 'produk_id', 'nama_produk', 'jenis', 'desain', 'ukuran',
        'teks_ucapan', 'nama_pengirim', 'nama_penerima', 'telepon_penerima',
        'alamat_pengiriman', 'tanggal_acara', 'jam_kirim', 'catatan',
        'harga', 'total', 'status', 'catatan_admin',
        'foto_dokumentasi', 'dokumentasi_diminta_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_acara' => 'date',
            'dokumentasi_diminta_at' => 'datetime',
        ];
    }

    public static function buatKode(): string
    {
        do {
            $kode = 'FF'.now()->format('ymd').'-'.strtoupper(Str::random(4));
        } while (self::where('kode', $kode)->exists());

        return $kode;
    }

    // ---------- Relasi ----------
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class);
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function pembayaranTerverifikasi(): HasMany
    {
        return $this->hasMany(Pembayaran::class)->where('status', 'terverifikasi');
    }

    public function progres(): HasMany
    {
        return $this->hasMany(ProgresPesanan::class);
    }

    public function pesan(): HasMany
    {
        return $this->hasMany(PesanPesanan::class);
    }

    // ---------- Status ----------
    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status][0] ?? $this->status;
    }

    public function getStatusBadgeAttribute(): string
    {
        return self::STATUS[$this->status][1] ?? 'secondary';
    }

    public function getStatusIkonAttribute(): string
    {
        return self::STATUS[$this->status][2] ?? 'bi-circle';
    }

    public function getIndeksTahapAttribute(): int
    {
        $i = array_search($this->status, self::TAHAP, true);

        return $i === false ? -1 : $i;
    }

    public function bisaDiubahPelanggan(): bool
    {
        return $this->status === 'menunggu_konfirmasi';
    }

    // ---------- Pembayaran ----------
    public function getTerbayarAttribute(): int
    {
        return (int) $this->pembayaranTerverifikasi->sum('jumlah');
    }

    public function getSisaAttribute(): int
    {
        return max(0, (int) $this->total - $this->terbayar);
    }

    public function getLunasAttribute(): bool
    {
        return $this->total > 0 && $this->sisa <= 0;
    }

    public function jumlahDp(): int
    {
        return (int) ceil($this->total * config('farzana.dp_persen') / 100);
    }

    public function adaMenungguVerifikasi(): bool
    {
        return $this->pembayaran()->where('status', 'menunggu')->exists();
    }

    public function getStatusPembayaranAttribute(): array
    {
        if ($this->status === 'menunggu_konfirmasi') {
            return ['Belum ditagih', 'secondary'];
        }
        if ($this->lunas) {
            return ['Lunas', 'success'];
        }
        if ($this->terbayar > 0) {
            return ['DP Terverifikasi', 'primary'];
        }
        if ($this->pembayaran->where('status', 'menunggu')->count() > 0) {
            return ['Menunggu Verifikasi', 'warning'];
        }

        return ['Belum Dibayar', 'danger'];
    }

    public function bisaBayar(): bool
    {
        return in_array($this->status, ['dikonfirmasi', 'diproses', 'dikirim', 'selesai'], true)
            && $this->sisa > 0;
    }

    public function getFotoDokumentasiUrlAttribute(): ?string
    {
        return $this->foto_dokumentasi ? Util::url($this->foto_dokumentasi) : null;
    }
}
