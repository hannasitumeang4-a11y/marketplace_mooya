<?php

namespace App\Http\Controllers\Api\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Produk;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UlasanController extends Controller
{
    public function index(Request $r)
    {
        return Ulasan::where('user_id', $r->user()->id)->with(['produk:id,nama,slug', 'fotos'])->latest()->paginate(10);
    }

    /** Ulasan hanya boleh dari pembeli yang pesanannya sudah dibayar. Satu ulasan per produk. */
    public function store(Request $r, Produk $produk)
    {
        $d = $r->validate([
            'rating' => 'required|integer|between:1,5',
            'komentar' => 'nullable|string|max:1000',
            'foto' => 'nullable|array|max:5',
            'foto.*' => 'image|max:3072',
        ]);

        $item = OrderItem::where('produk_id', $produk->id)
            ->whereHas('order', fn ($q) => $q->where('user_id', $r->user()->id)->whereIn('status', Order::STATUS_SUDAH_BAYAR))
            ->latest('id')->first();

        abort_if(! $item, 403, 'Anda hanya bisa mengulas produk yang sudah Anda beli dan bayar.');
        abort_if(Ulasan::where('user_id', $r->user()->id)->where('produk_id', $produk->id)->exists(), 422, 'Anda sudah mengulas produk ini.');

        $ulasan = Ulasan::create([
            'user_id' => $r->user()->id, 'produk_id' => $produk->id, 'order_id' => $item->order_id,
            'rating' => $d['rating'], 'komentar' => $d['komentar'] ?? null,
        ]);

        foreach ($r->file('foto', []) as $f) {
            $ulasan->fotos()->create(['path' => $f->store('ulasan', 'public')]);
        }

        return response()->json($ulasan->load('fotos'), 201);
    }

    public function update(Request $r, Ulasan $ulasan)
    {
        abort_unless($ulasan->user_id === $r->user()->id, 403);

        $d = $r->validate([
            'rating' => 'sometimes|required|integer|between:1,5',
            'komentar' => 'nullable|string|max:1000',
            'foto' => 'nullable|array|max:5',
            'foto.*' => 'image|max:3072',
        ]);

        $ulasan->update(collect($d)->only(['rating', 'komentar'])->all());

        $sisa = 5 - $ulasan->fotos()->count();
        foreach (array_slice($r->file('foto', []), 0, max($sisa, 0)) as $f) {
            $ulasan->fotos()->create(['path' => $f->store('ulasan', 'public')]);
        }

        return $ulasan->load('fotos');
    }

    public function hapusFoto(Request $r, Ulasan $ulasan, int $fotoId)
    {
        abort_unless($ulasan->user_id === $r->user()->id, 403);

        $foto = $ulasan->fotos()->findOrFail($fotoId);
        Storage::disk('public')->delete($foto->path);
        $foto->delete();

        return response()->json(['message' => 'Foto dihapus.']);
    }

    public function destroy(Request $r, Ulasan $ulasan)
    {
        abort_unless($ulasan->user_id === $r->user()->id, 403);

        foreach ($ulasan->fotos as $f) {
            Storage::disk('public')->delete($f->path);
        }
        $ulasan->delete();

        return response()->json(['message' => 'Ulasan dihapus.']);
    }
}
