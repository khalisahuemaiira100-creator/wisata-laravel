<?php
namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Services\PaymentGateway;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    public function handle(Request $r, PaymentGateway $gateway)
    {
        $payload = $r->all();
        if (!$gateway->signatureValid($payload)) {
            return response()->json(['pesan' => 'Tanda tangan tidak valid'], 403);   // sequence 10
        }
        $pay = Pembayaran::where('order_id', $payload['order_id'] ?? '')->first();
        if (!$pay) return response()->json(['pesan' => 'Order tidak ditemukan'], 404);

        $pay->terimaWebhook($payload);                                                // sequence 11-12
        return response()->json(['pesan' => 'OK']);
    }
}
