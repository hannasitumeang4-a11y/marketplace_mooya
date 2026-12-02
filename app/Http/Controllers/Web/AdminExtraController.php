<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Mitra;
use App\Models\Order;
use App\Models\Pengaturan;
use App\Models\UlasanPlatform;
use App\Models\User;
use Illuminate\Http\Request;

/** Halaman admin tambahan: pengguna, komisi, dan ulasan platform. */
class AdminExtraController extends Controller
{
    private const STATUS_SUKSES = ['dibayar', 'diproses', 'dikirim', 'selesai'];

    // ---------------- Pengguna ----------------

    public function pengguna(Request $request)
    {
        $users = User::with('mitra')
            ->withCount('orders')
            ->when($request->filled('role') && $request->role !== 'semua', fn ($q) => $q->where('role', $request->role))
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$request->q}%")
                ->orWhere('email', 'like', "%{$request->q}%")))
            ->latest()
            ->get();

        $ringkas = [
            'total' => User::count(),
            'pembeli' => User::where('role', 'pembeli')->count(),
            'mitra' => User::where('role', 'mitra')->count(),
            'nonaktif' => User::where('is_active', false)->count(),
        ];

        return view('admin.pengguna', compact('users', 'ringkas'));
    }

    public function penggunaToggle(Request $request, int $id)
    {
        $user = User::findOrFail($id);
        abort_if($user->id === $request->user()->id, 422, 'Kamu tidak bisa menonaktifkan akunmu sendiri.');

        $user->update(['is_active' => ! $user->is_active]);
        if (! $user->is_active) {
            $user->tokens()->delete(); // paksa keluar
        }

        return back()->with('success', $user->is_active ? 'Akun diaktifkan kembali.' : 'Akun dinonaktifkan.');
    }

    // ---------------- Komisi ----------------

    public function komisi(Request $request)
    {
        $dari = $request->input('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->input('sampai', now()->toDateString());

        $orders = Order::with(['mitra', 'user'])
            ->whereIn('status', self::STATUS_SUKSES)
            ->whereDate('dibayar_at', '>=', $dari)
            ->whereDate('dibayar_at', '<=', $sampai)
            ->latest('dibayar_at')
            ->get();

        $persen = (float) Pengaturan::ambil('komisi_persen', config('komisi.persen'));
        $totalOmzet = $orders->sum('total');
        $totalKomisi = $orders->sum('komisi_nominal');
        $totalBersih = $orders->sum('bersih_mitra');

        $rekapMitra = $orders->groupBy('mitra_id')->map(fn ($g) => [
            'mitra' => $g->first()->mitra?->nama_usaha ?? '-',
            'transaksi' => $g->count(),
            'omzet' => $g->sum('total'),
            'komisi' => $g->sum('komisi_nominal'),
            'bersih' => $g->sum('bersih_mitra'),
        ])->sortByDesc('komisi')->values();

        $komisiSeluruhnya = Order::whereIn('status', self::STATUS_SUKSES)->sum('komisi_nominal');

        // grafik: komisi harian pada periode + komisi per mitra
        $harian = [];
        for ($d = \Illuminate\Support\Carbon::parse($dari); $d->lte(\Illuminate\Support\Carbon::parse($sampai)); $d->addDay()) {
            $harian[$d->toDateString()] = ['komisi' => 0, 'omzet' => 0];
        }
        foreach ($orders as $o) {
            $k = $o->dibayar_at->toDateString();
            if (isset($harian[$k])) {
                $harian[$k]['komisi'] += $o->komisi_nominal;
                $harian[$k]['omzet'] += $o->total;
            }
        }
        $grafik = [
            'label' => collect($harian)->keys()->map(fn ($k) => \Illuminate\Support\Carbon::parse($k)->format('d M'))->values(),
            'komisi' => collect($harian)->pluck('komisi')->values(),
            'omzet' => collect($harian)->pluck('omzet')->values(),
            'mitraLabel' => $rekapMitra->pluck('mitra')->take(8)->values(),
            'mitraKomisi' => $rekapMitra->pluck('komisi')->take(8)->values(),
        ];

        return view('admin.komisi', compact(
            'dari', 'sampai', 'orders', 'persen', 'totalOmzet', 'totalKomisi', 'totalBersih', 'rekapMitra', 'komisiSeluruhnya', 'grafik'
        ));
    }

    public function komisiSimpan(Request $request)
    {
        $d = $request->validate(['persen' => 'required|numeric|min:0|max:50']);

        Pengaturan::simpan('komisi_persen', round((float) $d['persen'], 2));

        return back()->with('success', 'Persentase komisi diperbarui menjadi ' . $d['persen'] . '%. Berlaku untuk pesanan yang dibayar setelah ini.');
    }

    // ---------------- Ulasan platform ----------------

    public function ulasanPlatform()
    {
        $ulasan = UlasanPlatform::with('user')->latest()->get();
        $jumlah = $ulasan->count();
        $rata = $jumlah ? round($ulasan->avg('rating'), 1) : 0;
        $sebaran = collect([5, 4, 3, 2, 1])->mapWithKeys(fn ($b) => [$b => $ulasan->where('rating', $b)->count()]);

        return view('admin.ulasan-platform', compact('ulasan', 'jumlah', 'rata', 'sebaran'));
    }

    public function ulasanPlatformToggle(int $id)
    {
        $u = UlasanPlatform::findOrFail($id);
        $u->update(['tampil' => ! $u->tampil]);

        return back()->with('success', $u->tampil ? 'Ulasan ditampilkan di beranda.' : 'Ulasan disembunyikan dari beranda.');
    }

    public function ulasanPlatformHapus(int $id)
    {
        UlasanPlatform::findOrFail($id)->delete();

        return back()->with('success', 'Ulasan dihapus.');
    }
}
