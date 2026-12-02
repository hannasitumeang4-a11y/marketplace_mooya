<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;
use Illuminate\Http\Request;

/** Mitra melihat ulasan (beserta foto) dari pembeli untuk produknya, dan membalasnya. */
class MitraUlasanController extends Controller
{
    private function mitraId(Request $request): int
    {
        $mitra = $request->user()->mitra;
        abort_unless($mitra, 403, 'Profil mitra tidak ditemukan.');

        return $mitra->id;
    }

    public function index(Request $request)
    {
        $mitraId = $this->mitraId($request);
        $dasar = Ulasan::whereHas('produk', fn ($q) => $q->where('mitra_id', $mitraId));

        $ringkas = [
            'jumlah' => (clone $dasar)->count(),
            'rata' => round((float) (clone $dasar)->avg('rating'), 1),
            'belum' => (clone $dasar)->whereNull('balasan_mitra')->count(),
        ];

        $ulasan = (clone $dasar)
            ->with(['user:id,name', 'produk:id,nama', 'fotos'])
            ->when($request->boolean('belum'), fn ($q) => $q->whereNull('balasan_mitra'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('mitra.ulasan', compact('ulasan', 'ringkas'));
    }

    public function balas(Request $request, int $id)
    {
        $mitraId = $this->mitraId($request);
        $d = $request->validate(['balasan' => 'required|string|max:1000']);

        $ulasan = Ulasan::whereHas('produk', fn ($q) => $q->where('mitra_id', $mitraId))->findOrFail($id);
        $ulasan->update(['balasan_mitra' => $d['balasan'], 'balasan_at' => now()]);

        return back()->with('success', 'Balasan terkirim.');
    }
}
