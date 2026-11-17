<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Mitra extends Model
{
    protected $fillable = [
        'user_id', 'nama_usaha', 'kategori', 'asal', 'kontak', 'alamat', 'deskripsi', 'logo',
        'status_verifikasi', 'catatan_verifikasi', 'verified_at',
    ];
    protected $casts = ['verified_at' => 'datetime'];
    protected $appends = ['logo_url'];

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? Storage::disk('public')->url($this->logo) : null;
    }

    public function scopeTerverifikasi($q) { return $q->where('status_verifikasi', 'terverifikasi'); }

    public function user() { return $this->belongsTo(User::class); }
    public function produks() { return $this->hasMany(Produk::class); }
    public function orders() { return $this->hasMany(Order::class); }
    public function keuangans() { return $this->hasMany(KeuanganMitra::class); }
}
