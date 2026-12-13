<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';

    protected $fillable = ['user_id', 'pesanan_id', 'judul', 'isi', 'url', 'dibaca_at'];

    protected function casts(): array
    {
        return ['dibaca_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Kirim notifikasi ke satu pengguna. */
    public static function kirim(int $userId, string $judul, string $isi, ?int $pesananId = null, ?string $url = null): self
    {
        return self::create([
            'user_id' => $userId,
            'pesanan_id' => $pesananId,
            'judul' => $judul,
            'isi' => $isi,
            'url' => $url,
        ]);
    }

    /** Kirim notifikasi ke seluruh admin. */
    public static function keAdmin(string $judul, string $isi, ?int $pesananId = null, ?string $url = null): void
    {
        User::where('role', 'admin')->pluck('id')->each(
            fn ($id) => self::kirim($id, $judul, $isi, $pesananId, $url)
        );
    }
}
