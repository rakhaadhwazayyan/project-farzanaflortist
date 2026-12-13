<?php

namespace App\Models;

use App\Support\Util;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    protected $table = 'produk';

    protected $fillable = [
        'kategori_id', 'nama', 'slug', 'jenis', 'desain', 'ukuran',
        'harga', 'deskripsi', 'foto', 'aktif',
    ];

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function fotos(): HasMany
    {
        return $this->hasMany(ProdukFoto::class);
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('aktif', true);
    }

    public function getFotoUrlAttribute(): string
    {
        return Util::url($this->foto);
    }
}
