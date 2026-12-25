@extends('layouts.admin')
@section('konten')
@php($lok = $d->exists ? $d->media()->where('tipe','lokasi')->first() : null)
<form method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow space-y-3"
      action="{{ $d->exists ? route('admin.destinasi.update', $d) : route('admin.destinasi.store') }}">
    @csrf @if($d->exists) @method('PUT') @endif
    <h1 class="text-xl font-bold">{{ $d->exists ? 'Ubah' : 'Tambah' }} Destinasi</h1>
    <input name="nama_destinasi" value="{{ old('nama_destinasi', $d->nama_destinasi) }}" placeholder="Nama destinasi" class="w-full border rounded p-2" required>
    <select name="kategori_id" class="w-full border rounded p-2" required>@foreach($kategori as $k)<option value="{{ $k->id }}" @selected(old('kategori_id', $d->kategori_id) == $k->id)>{{ $k->nama_kategori }}</option>@endforeach</select>
    @if(auth()->user()->adalah('admin'))
    <select name="pengelola_id" class="w-full border rounded p-2"><option value="">— Pengelola —</option>@foreach($pengelola as $u)<option value="{{ $u->id }}" @selected(old('pengelola_id', $d->pengelola_id) == $u->id)>{{ $u->nama }}</option>@endforeach</select>
    <select name="status" class="w-full border rounded p-2">@foreach(['draft','menunggu_verifikasi','terbit'] as $s)<option @selected(old('status', $d->status ?? 'draft') == $s)>{{ $s }}</option>@endforeach</select>
    @endif
    <textarea name="deskripsi" rows="4" class="w-full border rounded p-2" placeholder="Deskripsi">{{ old('deskripsi', $d->deskripsi) }}</textarea>
    <input name="lokasi" value="{{ old('lokasi', $d->lokasi) }}" placeholder="Lokasi / alamat" class="w-full border rounded p-2">
    <input name="jam_buka" value="{{ old('jam_buka', $d->jam_buka) }}" placeholder="Jam buka" class="w-full border rounded p-2">
    <div class="grid grid-cols-2 gap-2">
        <input name="harga_tiket" type="number" step="500" value="{{ old('harga_tiket', $d->harga_tiket) }}" placeholder="Harga tiket" class="border rounded p-2" required>
        <input name="kuota" type="number" value="{{ old('kuota', $d->kuota) }}" placeholder="Kuota per hari" class="border rounded p-2" required>
        <input name="latitude" value="{{ old('latitude', $lok->latitude ?? '') }}" placeholder="Latitude" class="border rounded p-2">
        <input name="longitude" value="{{ old('longitude', $lok->longitude ?? '') }}" placeholder="Longitude" class="border rounded p-2">
    </div>
    <textarea name="peta_embed" rows="2" class="w-full border rounded p-2" placeholder="Kode embed peta (iframe) — opsional">{{ old('peta_embed', $d->peta_embed) }}</textarea>
    <label class="block text-sm">Gambar utama <input type="file" name="gambar" accept="image/*"></label>
    <label class="block text-sm">Foto tambahan <input type="file" name="foto[]" accept="image/*" multiple></label>
    <input name="video_url" placeholder="URL video (YouTube dsb.)" class="w-full border rounded p-2">
    <button class="bg-teal-700 text-white rounded px-4 py-2">Simpan</button>
</form>
@endsection
