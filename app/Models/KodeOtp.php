<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KodeOtp extends Model
{
    protected $table = 'kode_otps';
    protected $fillable = ['user_id', 'tujuan', 'kode_hash', 'kedaluwarsa_at', 'percobaan', 'dipakai_at'];
    protected $casts = ['kedaluwarsa_at' => 'datetime', 'dipakai_at' => 'datetime'];
}
