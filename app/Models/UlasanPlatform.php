<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UlasanPlatform extends Model
{
    protected $table = 'ulasan_platforms';
    protected $fillable = ['user_id', 'rating', 'komentar', 'tampil'];
    protected $casts = ['rating' => 'integer', 'tampil' => 'boolean'];

    public function user() { return $this->belongsTo(User::class); }
}
