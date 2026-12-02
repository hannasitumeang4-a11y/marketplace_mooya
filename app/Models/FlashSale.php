<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlashSale extends Model
{
    protected $table = 'flash_sales';
    protected $fillable = ['produk_id', 'mitra_id', 'harga_promo', 'stok_promo', 'terjual', 'mulai_at', 'selesai_at', 'dibatalkan_at'];
    protected $casts = [
        'harga_promo' => 'integer', 'stok_promo' => 'integer', 'terjual' => 'integer',
        'mulai_at' => 'datetime', 'selesai_at' => 'datetime', 'dibatalkan_at' => 'datetime',
    ];

    public function scopeBerjalan($q)
    {
        return $q->whereNull('dibatalkan_at')->where('mulai_at', '<=', now())->where('selesai_at', '>', now());
    }

    public function getSisaAttribute(): int
    {
        return max(0, $this->stok_promo - $this->terjual);
    }

    /** dibatalkan | akan_datang | berjalan | habis | berakhir */
    public function getStatusLabelAttribute(): string
    {
        if ($this->dibatalkan_at) return 'dibatalkan';
        if ($this->mulai_at->isFuture()) return 'akan_datang';
        if ($this->selesai_at->isPast()) return 'berakhir';
        return $this->sisa <= 0 ? 'habis' : 'berjalan';
    }

    public function produk() { return $this->belongsTo(Produk::class); }
    public function mitra() { return $this->belongsTo(Mitra::class); }
}
