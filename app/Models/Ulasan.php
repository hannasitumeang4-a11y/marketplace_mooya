<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    protected $fillable = ['user_id', 'produk_id', 'order_id', 'rating', 'komentar', 'balasan_mitra', 'balasan_at'];
    protected $casts = ['balasan_at' => 'datetime', 'rating' => 'integer'];

    public function user() { return $this->belongsTo(User::class); }
    public function produk() { return $this->belongsTo(Produk::class); }
    public function fotos() { return $this->hasMany(UlasanFoto::class); }
}
