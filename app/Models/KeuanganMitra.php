<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KeuanganMitra extends Model
{
    protected $fillable = ['mitra_id', 'order_id', 'tipe', 'jumlah', 'keterangan', 'tanggal'];
    protected $casts = ['tanggal' => 'date:Y-m-d', 'jumlah' => 'integer'];

    public function mitra() { return $this->belongsTo(Mitra::class); }
    public function order() { return $this->belongsTo(Order::class); }
}
