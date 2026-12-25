<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Destinasi, Promosi};
use Illuminate\Http\Request;

class PromosiController extends Controller
{
    public function index() { return view('admin.promosi', ['promosi' => Promosi::with('destinasi')->latest()->paginate(15), 'destinasi' => Destinasi::terbit()->get()]); }

    public function store(Request $r)
    {
        Promosi::create($r->validate([
            'destinasi_id' => 'required|exists:destinasi,id', 'judul' => 'required|max:150', 'isi' => 'nullable|string',
            'tanggal_mulai' => 'required|date', 'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]));
        return back()->with('sukses', 'Promosi dibuat (draft).');
    }

    public function terbitkan(Promosi $promosi) { $promosi->terbitkan(); return back()->with('sukses', 'Promosi diterbitkan.'); }
    public function akhiri(Promosi $promosi) { $promosi->akhiri(); return back()->with('sukses', 'Promosi diakhiri.'); }
    public function destroy(Promosi $promosi) { $promosi->delete(); return back()->with('sukses', 'Promosi dihapus.'); }
}
