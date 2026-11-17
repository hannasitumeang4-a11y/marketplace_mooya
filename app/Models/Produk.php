<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Produk extends Model
{
    protected $fillable = ['mitra_id', 'kategori_id', 'nama', 'slug', 'deskripsi', 'harga', 'stok', 'stok_minimum', 'aktif'];
    protected $casts = ['aktif' => 'boolean', 'harga' => 'integer', 'stok' => 'integer'];
    protected $appends = ['foto_utama_url'];

    /** Produk yang boleh tampil ke pembeli: aktif + mitra terverifikasi. */
    public function scopeTampil($q)
    {
        return $q->where('aktif', true)->whereHas('mitra', fn ($m) => $m->terverifikasi());
    }

    public function getFotoUtamaUrlAttribute(): ?string
    {
        if (! $this->relationLoaded('fotos')) {
            return null;
        }
        $f = $this->fotos->firstWhere('is_utama', true) ?? $this->fotos->first();
        return $f ? Storage::disk('public')->url($f->path) : null;
    }

    public function mitra() { return $this->belongsTo(Mitra::class); }
    public function kategori() { return $this->belongsTo(Kategori::class); }
    public function fotos() { return $this->hasMany(ProdukFoto::class)->orderByDesc('is_utama')->orderBy('urutan'); }
    public function stokRiwayats() { return $this->hasMany(StokRiwayat::class)->latest(); }
    public function ulasans() { return $this->hasMany(Ulasan::class); }
    public function wishlists() { return $this->hasMany(Wishlist::class); }
}
