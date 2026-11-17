<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ProdukFoto extends Model
{
    protected $fillable = ['produk_id', 'path', 'is_utama', 'urutan'];
    protected $casts = ['is_utama' => 'boolean'];
    protected $appends = ['url'];

    public function getUrlAttribute(): string { return Storage::disk('public')->url($this->path); }
    public function produk() { return $this->belongsTo(Produk::class); }
}
