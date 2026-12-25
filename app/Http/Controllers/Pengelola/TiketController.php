<?php
namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\ETiket;
use Illuminate\Http\Request;

class TiketController extends Controller
{
    public function form() { return view('admin.validasi_tiket'); }

    /** Validasi e-tiket di lokasi, catat kunjungan (activity: Pengelola Wisata). */
    public function validasi(Request $r)
    {
        $kode = $r->validate(['kode_tiket' => 'required|string'])['kode_tiket'];
        $tiket = ETiket::with('pemesanan.destinasi')->where('kode_tiket', $kode)->first();

        if (!$tiket || $tiket->pemesanan->destinasi->pengelola_id !== $r->user()->id && !$r->user()->adalah('admin')) {
            return back()->with('galat', 'E-tiket tidak ditemukan untuk destinasi Anda.');
        }
        return $tiket->validasi()
            ? back()->with('sukses', "E-tiket valid. {$tiket->pemesanan->jumlah_tiket} pengunjung tercatat.")
            : back()->with('galat', 'E-tiket tidak valid (sudah dipakai, belum lunas, atau bukan tanggal kunjungan).');
    }
}
