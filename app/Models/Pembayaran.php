<?php
namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Services\PaymentGateway;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Pembayaran extends Model
{
    use Auditable;
    protected $table = 'pembayaran';
    protected $fillable = ['pemesanan_id', 'verified_by', 'order_id', 'jumlah', 'metode', 'status', 'snap_token',
        'payment_url', 'bukti_bayar', 'catatan', 'dibayar_at'];
    protected function casts(): array { return ['dibayar_at' => 'datetime', 'jumlah' => 'decimal:2']; }

    public function pemesanan() { return $this->belongsTo(PemesananTiket::class, 'pemesanan_id'); }
    public function verifikator() { return $this->belongsTo(User::class, 'verified_by'); }

    /** Sequence 5-6: buat transaksi di gateway, simpan tautan pembayaran. */
    public static function buatTagihan(PemesananTiket $p): self
    {
        $pay = static::firstOrNew(['pemesanan_id' => $p->id]);
        if (!$pay->exists) {
            $pay->order_id = $p->kode_booking . '-' . now()->timestamp;
            $pay->jumlah = $p->total_bayar;
            $pay->save();
        }
        $res = app(PaymentGateway::class)->buatTransaksi($pay, $p);
        $pay->update(['snap_token' => $res['token'], 'payment_url' => $res['redirect_url']]);
        return $pay;
    }

    /** Sequence 9-12: terima webhook, ubah status lunas, terbitkan e-tiket, kirim email. */
    public function terimaWebhook(array $payload): void
    {
        DB::transaction(function () use ($payload) {
            $pay = static::whereKey($this->id)->lockForUpdate()->first();
            $status = $payload['transaction_status'] ?? '';
            $fraud = $payload['fraud_status'] ?? 'accept';
            $pay->metode = $payload['payment_type'] ?? $pay->metode;

            if (in_array($status, ['settlement', 'capture']) && $fraud === 'accept') {
                if ($pay->status === 'lunas') return; // idempotent
                $pay->update(['status' => 'lunas', 'dibayar_at' => now()]);
                $pay->pemesanan->update(['status' => 'lunas']);
                ETiket::terbitkanUntuk($pay->pemesanan);
                Notifikasi::antrekan($pay->pemesanan->user, 'konfirmasi_pemesanan', ['pemesanan_id' => $pay->pemesanan_id]);
                AuditLog::catat('pembayaran_lunas', 'pembayaran', $pay->id, null, ['order_id' => $pay->order_id]);
            } elseif (in_array($status, ['deny', 'cancel', 'failure'])) {
                $pay->update(['status' => 'gagal']);
                $pay->pemesanan->update(['status' => 'batal']);
            } elseif ($status === 'expire') {
                $pay->update(['status' => 'kedaluwarsa']);
                $pay->pemesanan->update(['status' => 'batal']);
            } else {
                $pay->save();
            }
        });
    }
}
