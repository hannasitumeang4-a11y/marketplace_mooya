<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'produk_id', 'nama_produk', 'harga', 'jumlah'];

    public function order() { return $this->belongsTo(Order::class); }
    public function produk() { return $this->belongsTo(Produk::class); }
}
