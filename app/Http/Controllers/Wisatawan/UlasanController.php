<?php
namespace App\Http\Controllers\Wisatawan;

use App\Http\Controllers\Controller;
use App\Models\{Destinasi, Ulasan};
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function create(Request $r, Destinasi $destinasi)
    {
        $lama = Ulasan::where(['destinasi_id' => $destinasi->id, 'user_id' => $r->user()->id])->first();
        return view('wisatawan.ulasan', ['d' => $destinasi, 'ulasan' => $lama]);
    }

    public function store(Request $r, Destinasi $destinasi)
    {
        $data = $r->validate(['rating' => 'required|integer|between:1,5', 'komentar' => 'nullable|string|max:1000']);
        try {
            Ulasan::kirim($r->user(), $destinasi, $data['rating'], $data['komentar'] ?? null);
        } catch (\DomainException $e) {
            return back()->withInput()->withErrors(['rating' => $e->getMessage()]);
        }
        return redirect()->route('destinasi.show', $destinasi)->with('sukses', 'Terima kasih, ulasan Anda tersimpan.');
    }
}
