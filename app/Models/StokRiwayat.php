<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokRiwayat extends Model
{
    protected $fillable = ['produk_id', 'user_id', 'order_id', 'tipe', 'jumlah', 'stok_sebelum', 'stok_sesudah', 'keterangan'];

    public function produk() { return $this->belongsTo(Produk::class); }
}
