<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Produk extends Model
{
    protected $fillable = ['mitra_id', 'kategori_id', 'nama', 'slug', 'jenis', 'deskripsi', 'harga', 'stok', 'stok_minimum', 'aktif', 'nonaktif_otomatis'];
    protected $casts = ['aktif' => 'boolean', 'nonaktif_otomatis' => 'boolean', 'harga' => 'integer', 'stok' => 'integer'];
    protected $appends = ['foto_utama_url', 'harga_efektif', 'flash'];

    /** Produk yang boleh tampil ke pembeli: aktif + mitra terverifikasi + akun pemilik mitra aktif. */
    public function scopeTampil($q)
    {
        return $q->where('aktif', true)->whereHas('mitra', fn ($m) => $m->terverifikasi()
            ->whereHas('user', fn ($u) => $u->where('is_active', true)));
    }

    public function getFotoUtamaUrlAttribute(): ?string
    {
        if (! $this->relationLoaded('fotos')) {
            return null;
        }
        $f = $this->fotos->firstWhere('is_utama', true) ?? $this->fotos->first();
        return $f ? Storage::disk('public')->url($f->path) : null;
    }

    /** Harga yang berlaku sekarang (harga flash sale bila sedang berjalan dan kuota masih ada). */
    public function getHargaEfektifAttribute(): int
    {
        $f = $this->relationLoaded('flashSaleAktif') ? $this->flashSaleAktif : null;

        return (int) ($f ? $f->harga_promo : $this->harga);
    }

    public function getFlashAttribute(): ?array
    {
        $f = $this->relationLoaded('flashSaleAktif') ? $this->flashSaleAktif : null;
        if (! $f) {
            return null;
        }

        return [
            'id' => $f->id,
            'harga_promo' => $f->harga_promo,
            'stok_promo' => $f->stok_promo,
            'terjual' => $f->terjual,
            'sisa' => $f->sisa,
            'selesai_at' => $f->selesai_at->toIso8601String(),
            'diskon_persen' => (int) round(100 * (1 - $f->harga_promo / max(1, $this->harga))),
        ];
    }

    public function mitra() { return $this->belongsTo(Mitra::class); }
    public function kategori() { return $this->belongsTo(Kategori::class); }
    public function fotos() { return $this->hasMany(ProdukFoto::class)->orderByDesc('is_utama')->orderBy('urutan'); }
    public function stokRiwayats() { return $this->hasMany(StokRiwayat::class)->latest(); }
    public function ulasans() { return $this->hasMany(Ulasan::class); }
    public function wishlists() { return $this->hasMany(Wishlist::class); }
    public function flashSales() { return $this->hasMany(FlashSale::class); }

    public function flashSaleAktif()
    {
        return $this->hasOne(FlashSale::class)->berjalan()->whereColumn('terjual', '<', 'stok_promo')->latest('id');
    }
}