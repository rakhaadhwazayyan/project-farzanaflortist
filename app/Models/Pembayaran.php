<?php

namespace App\Models;

use App\Support\Util;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    public const TIPE = ['dp' => 'Uang Muka (DP)', 'penuh' => 'Pembayaran Penuh', 'pelunasan' => 'Pelunasan'];

    protected $fillable = [
        'pesanan_id', 'tipe', 'jumlah', 'bank_pengirim', 'bukti',
        'status', 'catatan_admin', 'diverifikasi_at',
    ];

    protected function casts(): array
    {
        return ['diverifikasi_at' => 'datetime'];
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function getTipeLabelAttribute(): string
    {
        return self::TIPE[$this->tipe] ?? $this->tipe;
    }

    public function getStatusBadgeAttribute(): string
    {
        return ['menunggu' => 'warning', 'terverifikasi' => 'success', 'ditolak' => 'danger'][$this->status] ?? 'secondary';
    }

    public function getBuktiUrlAttribute(): string
    {
        return Util::url($this->bukti);
    }
}
