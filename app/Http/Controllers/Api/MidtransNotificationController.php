<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\MidtransService;
use App\Services\PesananService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Webhook Midtrans (PUBLIK, tanpa login). Keamanan ada pada signature_key + pencocokan nominal.
 * URL yang didaftarkan di dashboard Midtrans:  https://<alamat-publik>/api/midtrans/notifikasi
 */
class MidtransNotificationController extends Controller
{
    public function handle(Request $r, MidtransService $midtrans, PesananService $svc)
    {
        $n = $r->all();

        foreach (['order_id', 'status_code', 'gross_amount', 'transaction_status', 'signature_key'] as $kolom) {
            if (! isset($n[$kolom])) {
                return response()->json(['message' => "Field {$kolom} tidak ada."], 400);
            }
        }

        // 1. Tolak notifikasi palsu
        if (! $midtrans->signatureValid($n)) {
            Log::warning('Midtrans: signature TIDAK valid', ['order' => $n['order_id'], 'ip' => $r->ip()]);
            return response()->json(['message' => 'Signature tidak valid.'], 403);
        }

        // 2. Terapkan ke pesanan (aman untuk notifikasi ganda)
        try {
            $order = $svc->terapkanStatusMidtrans($n);
        } catch (ModelNotFoundException) {
            return response()->json(['message' => 'Order tidak dikenal, diabaikan.']);   // 200 agar Midtrans tidak mengulang terus
        } catch (\UnexpectedValueException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => 'OK', 'status' => $order->status]);
    }
}
