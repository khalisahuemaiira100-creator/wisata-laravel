@extends('layouts.admin')
@section('konten')
<h1 class="text-xl font-bold mb-3">Kategori Wisata</h1>
<form method="POST" action="{{ route('admin.kategori.store') }}" class="flex gap-2 mb-4">@csrf
    <input name="nama_kategori" placeholder="Nama kategori" class="border rounded p-2 flex-1" required><input name="deskripsi" placeholder="Deskripsi" class="border rounded p-2 flex-1">
    <button class="bg-teal-700 text-white px-4 rounded">Tambah</button></form>
<table class="w-full bg-white rounded shadow text-sm">
@foreach($kategori as $k)<tr class="border-b"><td class="p-2">
    <form method="POST" action="{{ route('admin.kategori.update', $k) }}" class="flex gap-2">@csrf @method('PUT')
        <input name="nama_kategori" value="{{ $k->nama_kategori }}" class="border rounded p-1"><input name="deskripsi" value="{{ $k->deskripsi }}" class="border rounded p-1 flex-1">
        <span class="p-1">{{ $k->destinasi_count }} destinasi</span><button class="underline">Simpan</button></form></td>
    <td><form method="POST" action="{{ route('admin.kategori.destroy', $k) }}">@csrf @method('DELETE')<button class="underline text-red-700">Hapus</button></form></td></tr>@endforeach</table>
@endsection
