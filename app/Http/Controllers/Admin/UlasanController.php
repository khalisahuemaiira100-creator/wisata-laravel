<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function index(Request $r)
    {
        $q = Ulasan::with('destinasi', 'user')->latest();
        if ($r->user()->adalah('pengelola')) $q->whereHas('destinasi', fn ($d) => $d->where('pengelola_id', $r->user()->id)); // rekap
        return view('admin.ulasan', ['ulasan' => $q->paginate(15)]);
    }

    public function moderasi(Request $r, Ulasan $ulasan)
    {
        $ulasan->moderasi($r->validate(['status' => 'required|in:terbit,disembunyikan'])['status']);
        return back()->with('sukses', 'Status ulasan diperbarui.');
    }
}
