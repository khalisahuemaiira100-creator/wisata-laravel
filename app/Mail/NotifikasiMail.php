<?php
namespace App\Mail;

use App\Models\Notifikasi;
use App\Models\PemesananTiket;
use Illuminate\Mail\Mailable;

class NotifikasiMail extends Mailable
{
    public function __construct(public Notifikasi $notifikasi) {}

    public function build()
    {
        $pemesanan = PemesananTiket::with('destinasi', 'etiket')->find($this->notifikasi->payload['pemesanan_id'] ?? 0);
        $judul = match ($this->notifikasi->jenis) {
            'konfirmasi_pemesanan' => 'Konfirmasi Pemesanan Tiket',
            'pembatalan' => 'Pemesanan Dibatalkan',
            'etiket' => 'E-Tiket Anda',
            default => 'Notifikasi',
        };
        return $this->subject($judul)->view('emails.notifikasi', [
            'judul' => $judul, 'jenis' => $this->notifikasi->jenis, 'pemesanan' => $pemesanan,
        ]);
    }
}
