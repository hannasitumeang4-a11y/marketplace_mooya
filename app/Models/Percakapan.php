<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Percakapan extends Model
{
    protected $table = 'percakapans';
    protected $fillable = ['user_id', 'mitra_id', 'terakhir_at'];
    protected $casts = ['terakhir_at' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }
    public function mitra() { return $this->belongsTo(Mitra::class); }
    public function pesans() { return $this->hasMany(PesanChat::class, 'percakapan_id'); }
    public function pesanTerakhir() { return $this->hasOne(PesanChat::class, 'percakapan_id')->latestOfMany(); }
}
