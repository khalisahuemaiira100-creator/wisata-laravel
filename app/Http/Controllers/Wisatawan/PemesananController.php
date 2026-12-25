<?php
namespace App\Http\Controllers\Wisatawan;

use App\Http\Controllers\Controller;
use App\Models\{Destinasi, Notifikasi, Pembayaran, PemesananTiket};
use Illuminate\Http\Request;

class PemesananController extends Controller
{
    public function index(Request $r)
    {
        $pemesanan = $r->user()->pemesanan()->with('destinasi', 'pembayaran', 'etiket')->latest()->paginate(10);
        return view('wisatawan.riwayat', compact('pemesanan'));
    }

    public function create(Destinasi $destinasi)
    {
        abort_unless($destinasi->status === 'terbit', 404);
        return view('wisatawan.pesan', ['d' => $destinasi]);
    }

    public function store(Request $r, Destinasi $destinasi)
    {
        $data = $r->validate([
            'tanggal_kunjungan' => 'required|date|after_or_equal:today',
            'jumlah_tiket' => 'required|integer|min:1|max:20',
            'nama_pemesan' => 'nullable|string|max:100',
            'email' => 'nullable|email',
            'no_hp' => 'nullable|string|max:20',
        ]);

        try {
            $pemesanan = PemesananTiket::pesan($r->user(), $destinasi, $data);   // cek kuota & simpan
        } catch (\DomainException $e) {
            return back()->withInput()->withErrors(['jumlah_tiket' => $e->getMessage()]);
        }

        try {
            Pembayaran::buatTagihan($pemesanan);                                  // buat transaksi gateway
        } catch (\Throwable $e) {
            report($e);
            // Pesanan tetap tersimpan; arahkan ke halaman pesanan agar pengguna tidak bingung.
            return redirect()->route('pemesanan.show', $pemesanan)->with('galat',
                'Pesanan tersimpan, tetapi pembayaran online belum tersedia. Silakan menunggu verifikasi admin' . ($this->simulasiAktif() ? ' atau gunakan tombol simulasi di bawah.' : '.'));
        }
        return redirect()->route('pemesanan.show', $pemesanan);
    }

    public function show(Request $r, PemesananTiket $pemesanan)
    {
        $this->milikSendiri($r, $pemesanan);
        return view('wisatawan.detail_pesanan', ['p' => $pemesanan->load('destinasi', 'pembayaran', 'etiket'), 'simulasi' => $this->simulasiAktif()]);
    }

    /** Simulasi pembayaran untuk demo/lokal saat kunci Midtrans belum diisi (meniru webhook "settlement"). */
    public function simulasiBayar(Request $r, PemesananTiket $pemesanan)
    {
        $this->milikSendiri($r, $pemesanan);
        abort_unless($this->simulasiAktif() && $pemesanan->status === 'menunggu_bayar', 403);

        $pay = $pemesanan->pembayaran ?? Pembayaran::create([
            'pemesanan_id' => $pemesanan->id, 'order_id' => $pemesanan->kode_booking . '-' . now()->timestamp, 'jumlah' => $pemesanan->total_bayar,
        ]);
        $pay->terimaWebhook(['transaction_status' => 'settlement', 'payment_type' => 'simulasi', 'fraud_status' => 'accept']);
        return redirect()->route('pemesanan.show', $pemesanan)->with('sukses', 'Pembayaran simulasi berhasil. E-tiket sudah terbit.');
    }

    private function simulasiAktif(): bool
    {
        return app()->environment('local') && !config('midtrans.server_key');
    }

    public function batalkan(Request $r, PemesananTiket $pemesanan)
    {
        $this->milikSendiri($r, $pemesanan);
        try { $pemesanan->batalkan(); } catch (\DomainException $e) { return back()->with('galat', $e->getMessage()); }
        Notifikasi::antrekan($r->user(), 'pembatalan', ['pemesanan_id' => $pemesanan->id]);
        return redirect()->route('pemesanan.index')->with('sukses', 'Pemesanan dibatalkan.');
    }

    public function cetakEtiket(Request $r, PemesananTiket $pemesanan)
    {
        $this->milikSendiri($r, $pemesanan);
        abort_unless($pemesanan->etiket, 404, 'E-tiket belum terbit (pembayaran belum lunas).');
        return $pemesanan->etiket->cetak();
    }

    private function milikSendiri(Request $r, PemesananTiket $p): void { abort_unless($p->user_id === $r->user()->id, 403); }
}
