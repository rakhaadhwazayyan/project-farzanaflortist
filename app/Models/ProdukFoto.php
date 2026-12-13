<?php

namespace App\Models;

use App\Support\Util;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProdukFoto extends Model
{
    protected $table = 'produk_foto';

    protected $fillable = ['produk_id', 'path', 'keterangan'];

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class);
    }

    public function getUrlAttribute(): string
    {
        return Util::url($this->path);
    }
}
