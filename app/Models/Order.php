<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    /** Status yang artinya pesanan sudah dibayar (dipakai untuk keuangan, laporan, dan syarat ulasan). */
    public const STATUS_SUDAH_BAYAR = ['dibayar', 'diproses', 'dikirim', 'selesai'];

    protected $fillable = ['order_id', 'user_id', 'mitra_id', 'total', 'status', 'jenis', 'alamat_pengiriman', 'catatan', 'expired_at', 'dibayar_at', 'komisi_persen', 'komisi_nominal', 'bersih_mitra'];
    protected $casts = ['expired_at' => 'datetime', 'dibayar_at' => 'datetime', 'total' => 'integer'];

    public function user() { return $this->belongsTo(User::class); }
    public function mitra() { return $this->belongsTo(Mitra::class); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function pembayaran() { return $this->hasOne(Pembayaran::class)->latestOfMany(); }
    public function pembayarans() { return $this->hasMany(Pembayaran::class); }
    public function pengiriman() { return $this->hasOne(Pengiriman::class); }
}
