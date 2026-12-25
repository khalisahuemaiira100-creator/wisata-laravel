<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{ETiket, Notifikasi, Pembayaran};
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index() { return view('admin.pembayaran', ['pembayaran' => Pembayaran::with('pemesanan.destinasi', 'verifikator')->latest()->paginate(15)]); }

    /** Verifikasi manual oleh admin (cadangan bila webhook gagal). */
    public function verifikasi(Request $r, Pembayaran $pembayaran)
    {
        $data = $r->validate(['catatan' => 'nullable|string|max:500']);
        $pembayaran->update(['status' => 'lunas', 'dibayar_at' => now(), 'verified_by' => $r->user()->id, 'catatan' => $data['catatan'] ?? null]);
        $pembayaran->pemesanan->update(['status' => 'lunas']);
        ETiket::terbitkanUntuk($pembayaran->pemesanan);
        Notifikasi::antrekan($pembayaran->pemesanan->user, 'konfirmasi_pemesanan', ['pemesanan_id' => $pembayaran->pemesanan_id]);
        return back()->with('sukses', 'Pembayaran diverifikasi.');
    }
}
