<?php
namespace App\Services;

use App\Models\Pembayaran;
use App\Models\PemesananTiket;
use Illuminate\Support\Facades\Http;

/**
 * Integrasi Payment Gateway (Midtrans Snap - sandbox).
 * Konfigurasi di config/services.php -> 'midtrans'.
 */
class PaymentGateway
{
    public function buatTransaksi(Pembayaran $pay, PemesananTiket $p): array
    {
        if (!config('midtrans.server_key')) throw new \RuntimeException('Kunci Midtrans belum diisi.');
        $base = config('midtrans.is_production') ? 'https://app.midtrans.com' : 'https://app.sandbox.midtrans.com';

        $res = Http::withBasicAuth(config('midtrans.server_key'), '')
            ->acceptJson()->post("$base/snap/v1/transactions", [
                'transaction_details' => ['order_id' => $pay->order_id, 'gross_amount' => (int) $pay->jumlah],
                'customer_details' => ['first_name' => $p->nama_pemesan, 'email' => $p->email, 'phone' => $p->no_hp],
                'item_details' => [[
                    'id' => 'DST-' . $p->destinasi_id,
                    'price' => (int) $p->destinasi->harga_tiket,
                    'quantity' => $p->jumlah_tiket,
                    'name' => mb_substr('Tiket ' . $p->destinasi->nama_destinasi, 0, 50),
                ]],
                'expiry' => ['unit' => 'hours', 'duration' => 2],
            ]);

        if ($res->failed()) throw new \RuntimeException('Gagal membuat transaksi gateway: ' . $res->body());
        return $res->json(); // ['token' => ..., 'redirect_url' => ...]
    }

    /** Sequence 10: verifikasi tanda tangan webhook. signature = sha512(order_id + status_code + gross_amount + server_key) */
    public function signatureValid(array $payload): bool
    {
        $expected = hash('sha512',
            ($payload['order_id'] ?? '') . ($payload['status_code'] ?? '') . ($payload['gross_amount'] ?? '') . config('midtrans.server_key'));
        return hash_equals($expected, (string) ($payload['signature_key'] ?? ''));
    }
}
