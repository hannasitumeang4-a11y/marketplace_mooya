<?php

namespace App\Http\Controllers\Api\Pembeli;

use App\Http\Controllers\Controller;
use App\Services\MidtransService;
use App\Services\PesananService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    /**
     * Keranjang -> pesanan (menunggu_pembayaran) -> Snap token.
     * Total dihitung di SERVER dari harga database. Frontend cukup membuka popup Snap dengan snap_token.
     */
    public function checkout(Request $r, PesananService $svc, MidtransService $midtrans)
    {
        $d = $r->validate([
            'alamat_pengiriman' => 'required|string|min:10|max:500',
            'catatan' => 'nullable|string|max:255',
        ]);

        $order = $svc->buatDariKeranjang($r->user(), $d);

        try {
            $snap = $midtrans->buatSnapToken($order);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'message' => 'Pesanan dibuat, tetapi token pembayaran gagal dibuat. Buka pesanan lalu tekan Bayar untuk mencoba lagi.',
                'order' => $order,
            ], 502);
        }

        $svc->simpanToken($order, $snap['token']);

        return response()->json([
            'message' => 'Pesanan dibuat. Silakan selesaikan pembayaran.',
            'order' => $order,
            'snap_token' => $snap['token'],
            'redirect_url' => $snap['redirect_url'],
            'client_key' => config('midtrans.client_key'),
            'snap_js_url' => config('midtrans.snap_js'),
        ], 201);
    }
}
