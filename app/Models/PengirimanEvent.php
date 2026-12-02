<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengirimanEvent extends Model
{
    protected $table = 'pengiriman_events';
    protected $fillable = ['pengiriman_id', 'kode', 'keterangan', 'lat', 'lng', 'waktu'];
    protected $casts = ['waktu' => 'datetime', 'lat' => 'float', 'lng' => 'float'];

    public function pengiriman() { return $this->belongsTo(Pengiriman::class); }
}
