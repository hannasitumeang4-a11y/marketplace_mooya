<?php

namespace App\Http\Controllers\Api\Mitra;

use App\Http\Controllers\Concerns\MitraSaatIni;
use App\Http\Controllers\Controller;
use App\Models\KeuanganMitra;
use App\Services\KeuanganService;
use Illuminate\Http\Request;

class KeuanganController extends Controller
{
    use MitraSaatIni;

    public function index(Request $r)
    {
        $r->validate(['tipe' => 'nullable|in:pemasukan,pengeluaran,penarikan', 'dari' => 'nullable|date', 'sampai' => 'nullable|date']);

        return KeuanganMitra::where('mitra_id', $this->mitra($r)->id)
            ->when($r->tipe, fn ($q, $v) => $q->where('tipe', $v))
            ->when($r->dari, fn ($q, $v) => $q->whereDate('tanggal', '>=', $v))
            ->when($r->sampai, fn ($q, $v) => $q->whereDate('tanggal', '<=', $v))
            ->with('order:id,order_id')
            ->orderByDesc('tanggal')->orderByDesc('id')
            ->paginate(20);
    }

    public function ringkasan(Request $r, KeuanganService $svc)
    {
        $r->validate(['dari' => 'nullable|date', 'sampai' => 'nullable|date']);

        return $svc->ringkasan($this->mitra($r)->id, $r->dari, $r->sampai);
    }

    /** Catat pengeluaran manual atau penarikan saldo. Pemasukan otomatis dari pesanan, bukan input manual. */
    public function store(Request $r, KeuanganService $svc)
    {
        $mitra = $this->mitra($r);

        $d = $r->validate([
            'tipe' => 'required|in:pengeluaran,penarikan',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string|max:200',
            'tanggal' => 'nullable|date',
        ]);

        if ($d['tipe'] === 'penarikan') {
            abort_if($d['jumlah'] > $svc->saldo($mitra->id), 422, 'Saldo tidak cukup untuk penarikan ini.');
        }

        $row = KeuanganMitra::create([
            'mitra_id' => $mitra->id, 'tipe' => $d['tipe'], 'jumlah' => $d['jumlah'],
            'keterangan' => $d['keterangan'] ?? null, 'tanggal' => $d['tanggal'] ?? now()->toDateString(),
        ]);

        return response()->json($row, 201);
    }

    public function destroy(Request $r, int $id)
    {
        $row = KeuanganMitra::where('mitra_id', $this->mitra($r)->id)->findOrFail($id);
        abort_if($row->tipe === 'pemasukan' || $row->order_id, 422, 'Catatan dari pesanan (pemasukan dan komisi platform) tidak bisa dihapus.');
        $row->delete();

        return response()->json(['message' => 'Catatan dihapus.']);
    }
}
