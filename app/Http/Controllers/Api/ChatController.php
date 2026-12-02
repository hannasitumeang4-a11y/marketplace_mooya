<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mitra;
use App\Models\Order;
use App\Models\Percakapan;
use App\Models\PesanChat;
use Illuminate\Http\Request;

/** Chat pembeli <-> mitra, dengan opsi "menanyakan pesanan tertentu" seperti di marketplace besar. */
class ChatController extends Controller
{
    private function peran(Request $r): string
    {
        abort_unless(in_array($r->user()->role, ['pembeli', 'mitra'], true), 403, 'Chat hanya untuk pembeli dan mitra.');

        return $r->user()->role;
    }

    private function dasar(Request $r)
    {
        $peran = $this->peran($r);
        $q = Percakapan::query();

        if ($peran === 'pembeli') {
            return $q->where('user_id', $r->user()->id);
        }

        return $q->where('mitra_id', $r->user()->mitra?->id ?? 0);
    }

    private function milik(Request $r, int $id): Percakapan
    {
        return $this->dasar($r)->findOrFail($id);
    }

    public function index(Request $r)
    {
        $me = $r->user()->id;
        $pembeli = $this->peran($r) === 'pembeli';

        return $this->dasar($r)
            ->with(['user:id,name,avatar', 'mitra:id,nama_usaha,logo', 'pesanTerakhir'])
            ->withCount(['pesans as belum_dibaca' => fn ($q) => $q->where('pengirim_id', '!=', $me)->whereNull('dibaca_at')])
            ->orderByDesc('terakhir_at')->orderByDesc('id')
            ->get()
            ->map(fn ($c) => [
                'id' => $c->id,
                'mitra_id' => $c->mitra_id,
                'nama' => $pembeli ? ($c->mitra->nama_usaha ?? 'Toko') : ($c->user->name ?? 'Pembeli'),
                'foto' => $pembeli ? $c->mitra?->logo_url : $c->user?->avatar_url,
                'belum_dibaca' => $c->belum_dibaca,
                'terakhir' => $c->pesanTerakhir ? mb_strimwidth($c->pesanTerakhir->isi, 0, 60, '…') : 'Mulai percakapan',
                'terakhir_at' => $c->terakhir_at?->toIso8601String(),
            ]);
    }

    /** Pembeli memulai (atau membuka kembali) percakapan dengan sebuah toko. */
    public function mulai(Request $r)
    {
        abort_unless($this->peran($r) === 'pembeli', 403, 'Hanya pembeli yang dapat memulai chat.');
        $d = $r->validate(['mitra_id' => 'required|integer|exists:mitras,id']);

        $mitra = Mitra::terverifikasi()->findOrFail($d['mitra_id']);
        $c = Percakapan::firstOrCreate(['user_id' => $r->user()->id, 'mitra_id' => $mitra->id]);

        return response()->json(['id' => $c->id, 'nama' => $mitra->nama_usaha]);
    }

    public function pesan(Request $r, int $id)
    {
        $c = $this->milik($r, $id);
        $me = $r->user()->id;
        $setelah = (int) $r->query('setelah', 0);

        $pesan = PesanChat::where('percakapan_id', $c->id)
            ->when($setelah, fn ($q) => $q->where('id', '>', $setelah))
            ->with('order.items')
            ->orderBy('id')->limit(200)->get();

        // pesan lawan bicara dianggap terbaca ketika percakapan dibuka
        PesanChat::where('percakapan_id', $c->id)->where('pengirim_id', '!=', $me)->whereNull('dibaca_at')
            ->update(['dibaca_at' => now()]);

        return $pesan->map(fn ($p) => $this->bentuk($p, $me))->values();
    }

    public function kirim(Request $r, int $id)
    {
        $c = $this->milik($r, $id);
        $d = $r->validate([
            'isi' => 'required|string|max:1000',
            'order_id' => 'nullable|string|max:40',
        ]);

        $orderId = null;
        if (! empty($d['order_id'])) {
            $orderId = Order::where('order_id', $d['order_id'])
                ->where('user_id', $c->user_id)->where('mitra_id', $c->mitra_id)->value('id');
            abort_unless($orderId, 422, 'Pesanan tidak ditemukan pada percakapan ini.');
        }

        $p = PesanChat::create([
            'percakapan_id' => $c->id,
            'pengirim_id' => $r->user()->id,
            'isi' => trim($d['isi']),
            'order_id' => $orderId,
        ]);
        $c->update(['terakhir_at' => now()]);

        return response()->json($this->bentuk($p->load('order.items'), $r->user()->id), 201);
    }

    /** Daftar pesanan antara pembeli dan toko ini, untuk pop-up "pilih pesanan yang ingin ditanyakan". */
    public function pesanan(Request $r, int $id)
    {
        $c = $this->milik($r, $id);

        return Order::where('user_id', $c->user_id)->where('mitra_id', $c->mitra_id)
            ->with('items')->latest()->limit(20)->get()
            ->map(fn ($o) => [
                'order_id' => $o->order_id,
                'status' => $o->status,
                'total' => $o->total,
                'tanggal' => $o->created_at->format('d M Y'),
                'ringkas' => $o->items->map(fn ($i) => $i->nama_produk . ' ×' . $i->jumlah)->implode(', '),
            ]);
    }

    public function belumDibaca(Request $r)
    {
        if (! in_array($r->user()->role, ['pembeli', 'mitra'], true)) {
            return response()->json(['jumlah' => 0]);
        }

        $jumlah = PesanChat::whereIn('percakapan_id', $this->dasar($r)->select('id'))
            ->where('pengirim_id', '!=', $r->user()->id)->whereNull('dibaca_at')->count();

        return response()->json(['jumlah' => $jumlah]);
    }

    private function bentuk(PesanChat $p, int $me): array
    {
        $o = $p->order;

        return [
            'id' => $p->id,
            'saya' => $p->pengirim_id === $me,
            'isi' => $p->isi,
            'waktu' => $p->created_at->toIso8601String(),
            'order' => $o ? [
                'order_id' => $o->order_id,
                'status' => $o->status,
                'total' => $o->total,
                'ringkas' => $o->items->map(fn ($i) => $i->nama_produk . ' ×' . $i->jumlah)->implode(', '),
            ] : null,
        ];
    }
}
