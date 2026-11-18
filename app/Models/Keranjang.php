<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Keranjang belanja: satu pembeli = satu keranjang. Isi keranjang hanya boleh dari satu mitra. */
class Keranjang extends Model
{
    protected $fillable = ['user_id'];

    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(KeranjangItem::class); }
}
