<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

/** Admin: melihat SEMUA transaksi (hanya baca). Tidak ada endpoint untuk mengubah atau menghapus transaksi. */
class TransaksiController extends Controller
{
    public function index(Request $r)
    {
        $r->validate(['status' => 'nullable|string|max:30', 'dari' => 'nullable|date', 'sampai' => 'nullable|date']);

        return Order::with(['user:id,name,email', 'mitra:id,nama_usaha', 'pembayaran'])
            ->when($r->status, fn ($q, $v) => $q->where('status', $v))
            ->when($r->mitra_id, fn ($q, $v) => $q->where('mitra_id', $v))
            ->when($r->q, fn ($q, $v) => $q->where('order_id', 'like', "%$v%"))
            ->when($r->dari, fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when($r->sampai, fn ($q, $v) => $q->whereDate('created_at', '<=', $v))
            ->latest()->paginate(20);
    }

    public function show(int $id)
    {
        return Order::with(['user:id,name,email,telepon', 'mitra:id,nama_usaha', 'items', 'pembayarans'])->findOrFail($id);
    }
}
