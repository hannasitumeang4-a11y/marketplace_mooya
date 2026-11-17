<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = ['order_id', 'snap_token', 'transaction_id', 'metode', 'status', 'waktu_bayar', 'payload'];
    protected $casts = ['waktu_bayar' => 'datetime', 'payload' => 'array'];

    public function order() { return $this->belongsTo(Order::class); }
}
