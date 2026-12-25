<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Destinasi, Kategori, Media, User};
use Illuminate\Http\Request;

/** Dipakai admin (semua destinasi) dan pengelola (hanya destinasi miliknya). */
class DestinasiController extends Controller
{
    public function index(Request $r)
    {
        $q = Destinasi::with('kategori', 'pengelola')->latest();
        if ($r->user()->adalah('pengelola')) $q->where('pengelola_id', $r->user()->id);
        return view('admin.destinasi.index', ['destinasi' => $q->paginate(15)]);
    }

    public function create() { return view('admin.destinasi.form', $this->opsi(new Destinasi)); }

    public function store(Request $r)
    {
        $d = Destinasi::create($this->validasi($r) + ['pengelola_id' => $r->user()->adalah('pengelola') ? $r->user()->id : $r->pengelola_id]);
        $this->simpanMedia($r, $d);
        return redirect()->route('admin.destinasi.index')->with('sukses', 'Destinasi tersimpan.');
    }

    public function edit(Request $r, Destinasi $destinasi)
    {
        $this->otorisasi($r, $destinasi);
        return view('admin.destinasi.form', $this->opsi($destinasi));
    }

    public function update(Request $r, Destinasi $destinasi)
    {
        $this->otorisasi($r, $destinasi);
        $data = $this->validasi($r);
        if ($r->user()->adalah('pengelola')) $data['status'] = 'menunggu_verifikasi'; // perlu verifikasi admin
        $destinasi->update($data);
        $this->simpanMedia($r, $destinasi);
        return redirect()->route('admin.destinasi.index')->with('sukses', 'Destinasi diperbarui.');
    }

    public function destroy(Destinasi $destinasi)
    {
        $destinasi->delete();
        return back()->with('sukses', 'Destinasi dihapus.');
    }

    /** Admin memverifikasi konten lalu mempublikasikan. */
    public function verifikasi(Destinasi $destinasi)
    {
        $destinasi->publikasikan();
        return back()->with('sukses', 'Destinasi dipublikasikan.');
    }

    private function validasi(Request $r): array
    {
        $data = $r->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'nama_destinasi' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'lokasi' => 'nullable|string|max:255',
            'jam_buka' => 'nullable|string|max:100',
            'peta_embed' => 'nullable|string',
            'harga_tiket' => 'required|numeric|min:0',
            'kuota' => 'required|integer|min:0',
            'status' => 'nullable|in:draft,menunggu_verifikasi,terbit',
            'gambar' => 'nullable|image|max:2048',
            'pengelola_id' => 'nullable|exists:users,id',
        ]);
        if ($r->hasFile('gambar')) $data['gambar'] = $r->file('gambar')->store('destinasi', 'public');
        else unset($data['gambar']);
        if ($r->user()->adalah('pengelola')) unset($data['status'], $data['pengelola_id']);
        return $data;
    }

    private function simpanMedia(Request $r, Destinasi $d): void
    {
        foreach ((array) $r->file('foto') as $f) Media::unggah($d, $f, 'foto');
        if ($r->filled('video_url')) $d->media()->create(['tipe' => 'video', 'url' => $r->video_url]);
        if ($r->filled('latitude') && $r->filled('longitude'))
            $d->media()->updateOrCreate(['tipe' => 'lokasi'], ['latitude' => $r->latitude, 'longitude' => $r->longitude]);
    }

    private function opsi(Destinasi $d): array
    {
        return ['d' => $d, 'kategori' => Kategori::all(),
            'pengelola' => User::whereHas('role', fn ($q) => $q->where('nama_role', 'pengelola'))->get()];
    }

    private function otorisasi(Request $r, Destinasi $d): void
    {
        abort_if($r->user()->adalah('pengelola') && $d->pengelola_id !== $r->user()->id, 403);
    }
}
