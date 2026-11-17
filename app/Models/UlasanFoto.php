<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class UlasanFoto extends Model
{
    protected $fillable = ['ulasan_id', 'path'];
    protected $appends = ['url'];

    public function getUrlAttribute(): string { return Storage::disk('public')->url($this->path); }
    public function ulasan() { return $this->belongsTo(Ulasan::class); }
}
