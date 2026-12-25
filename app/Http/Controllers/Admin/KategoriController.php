<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index() { return view('admin.kategori', ['kategori' => Kategori::withCount('destinasi')->get()]); }

    public function store(Request $r)
    {
        Kategori::create($r->validate(['nama_kategori' => 'required|max:100|unique:kategori', 'deskripsi' => 'nullable|string']));
        return back()->with('sukses', 'Kategori ditambahkan.');
    }

    public function update(Request $r, Kategori $kategori)
    {
        $kategori->update($r->validate(['nama_kategori' => "required|max:100|unique:kategori,nama_kategori,{$kategori->id}", 'deskripsi' => 'nullable|string']));
        return back()->with('sukses', 'Kategori diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->destinasi()->exists()) return back()->with('galat', 'Kategori masih dipakai destinasi.');
        $kategori->delete();
        return back()->with('sukses', 'Kategori dihapus.');
    }
}
