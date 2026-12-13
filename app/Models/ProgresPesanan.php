<?php

namespace App\Models;

use App\Support\Util;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgresPesanan extends Model
{
    protected $table = 'progres_pesanan';

    protected $fillable = ['pesanan_id', 'user_id', 'status', 'keterangan', 'foto'];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? Util::url($this->foto) : null;
    }

    public function getStatusLabelAttribute(): string
    {
        return Pesanan::STATUS[$this->status][0] ?? $this->status;
    }
}
