<?php

namespace App\Http\Controllers\Api\Mitra;

use App\Http\Controllers\Concerns\MitraSaatIni;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/** Hanya baca. Mitra hanya bisa melihat pesanan miliknya sendiri. */
class PesananController extends Controller
{
    use MitraSaatIni;

    public function index(Request $r)
    {
        return $this->mitra($r)->orders()
            ->with(['user:id,name,telepon', 'items', 'pembayaran'])
            ->when($r->status, fn ($q, $v) => $q->where('status', $v))
            ->latest()->paginate(15);
    }

    public function show(Request $r, int $id)
    {
        return $this->mitra($r)->orders()->with(['user:id,name,telepon', 'items', 'pembayaran'])->findOrFail($id);
    }
}
