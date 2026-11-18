<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KeranjangItem extends Model
{
    protected $fillable = ['keranjang_id', 'produk_id', 'jumlah'];
    protected $casts = ['jumlah' => 'integer'];

    public function keranjang() { return $this->belongsTo(Keranjang::class); }
    public function produk() { return $this->belongsTo(Produk::class); }
}
