<?php
namespace App\Http\Controllers;

use App\Models\{Destinasi, Kategori, Popularitas, Promosi};
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function index(Request $r)
    {
        $destinasi = Destinasi::terbit()->with('kategori', 'popularitas')
            ->when($r->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('nama_destinasi', 'like', "%$v%")->orWhere('lokasi', 'like', "%$v%")))
            ->when($r->kategori, fn ($q, $v) => $q->where('kategori_id', $v))
            ->latest()->paginate(9)->withQueryString();

        return view('publik.beranda', [
            'destinasi' => $destinasi,
            'kategori' => Kategori::all(),
            'promosi' => Promosi::aktif()->with('destinasi')->latest()->take(5)->get(),
            'populer' => $this->populer(),
        ]);
    }

    public function show(Request $r, Destinasi $destinasi)
    {
        abort_unless($destinasi->status === 'terbit', 404); // sequence 5: tolak jika belum dipublikasikan

        // Abaikan view ganda dalam satu sesi
        $kunci = "view_{$destinasi->id}";
        if (!$r->session()->has($kunci)) {
            $r->session()->put($kunci, true);
            $p = Popularitas::firstOrCreate(['destinasi_id' => $destinasi->id]);
            $p->increment('jumlah_view');           // 6. Simpan jumlah view
            Popularitas::hitung();                   // 7. Hitung ulang skor & peringkat
        }

        $destinasi->load('kategori', 'media', 'popularitas', 'promosi');
        $ulasan = $destinasi->ulasan()->where('status', 'terbit')->with('user')->latest()->paginate(5);
        return view('publik.detail', ['d' => $destinasi, 'ulasan' => $ulasan, 'populer' => $this->populer()]);
    }

    /** Endpoint polling (4 detik) untuk grafik & rekomendasi tanpa muat ulang. */
    public function populerJson()
    {
        return response()->json($this->populer());
    }

    private function populer()
    {
        return Popularitas::with('destinasi:id,nama_destinasi,slug,gambar')
            ->whereHas('destinasi', fn ($q) => $q->where('status', 'terbit'))
            ->orderBy('peringkat')->take(5)->get()
            ->map(fn ($p) => [
                'peringkat' => $p->peringkat, 'nama' => $p->destinasi->nama_destinasi, 'slug' => $p->destinasi->slug,
                'view' => $p->jumlah_view, 'kunjungan' => $p->jumlah_kunjungan, 'rating' => (float) $p->rata_rating,
            ]);
    }
}
