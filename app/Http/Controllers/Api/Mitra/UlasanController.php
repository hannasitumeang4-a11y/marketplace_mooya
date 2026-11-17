<?php

namespace App\Http\Controllers\Api\Mitra;

use App\Http\Controllers\Concerns\MitraSaatIni;
use App\Http\Controllers\Controller;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    use MitraSaatIni;

    public function index(Request $r)
    {
        $mitraId = $this->mitra($r)->id;

        return Ulasan::whereHas('produk', fn ($q) => $q->where('mitra_id', $mitraId))
            ->with(['user:id,name', 'produk:id,nama', 'fotos'])
            ->when($r->boolean('belum_dibalas'), fn ($q) => $q->whereNull('balasan_mitra'))
            ->latest()->paginate(15);
    }

    public function balas(Request $r, int $id)
    {
        $mitraId = $this->mitra($r)->id;
        $d = $r->validate(['balasan' => 'required|string|max:1000']);

        $ulasan = Ulasan::whereHas('produk', fn ($q) => $q->where('mitra_id', $mitraId))->findOrFail($id);
        $ulasan->update(['balasan_mitra' => $d['balasan'], 'balasan_at' => now()]);

        return $ulasan->load('fotos');
    }
}
