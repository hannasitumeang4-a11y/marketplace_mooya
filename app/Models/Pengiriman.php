<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengiriman extends Model
{
    protected $table = 'pengirimans';
    protected $fillable = [
        'order_id', 'resi', 'kurir_nama', 'kurir_hp', 'kendaraan', 'plat',
        'asal_lat', 'asal_lng', 'asal_alamat', 'tujuan_lat', 'tujuan_lng', 'tujuan_alamat',
        'rute', 'jarak_m', 'durasi_nyata_detik', 'durasi_simulasi_detik', 'mulai_at', 'selesai_at',
    ];
    protected $casts = [
        'rute' => 'array', 'mulai_at' => 'datetime', 'selesai_at' => 'datetime',
        'asal_lat' => 'float', 'asal_lng' => 'float', 'tujuan_lat' => 'float', 'tujuan_lng' => 'float',
    ];

    public function order() { return $this->belongsTo(Order::class); }
    public function events() { return $this->hasMany(PengirimanEvent::class)->orderBy('waktu'); }
}
