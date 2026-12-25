@extends('layouts.admin')
@section('konten')
<h1 class="text-xl font-bold mb-3">Event & Promosi</h1>
<form method="POST" action="{{ route('admin.promosi.store') }}" class="grid grid-cols-5 gap-2 mb-4">@csrf
    <select name="destinasi_id" class="border rounded p-2">@foreach($destinasi as $d)<option value="{{ $d->id }}">{{ $d->nama_destinasi }}</option>@endforeach</select>
    <input name="judul" placeholder="Judul" class="border rounded p-2" required><input type="date" name="tanggal_mulai" class="border rounded p-2" required><input type="date" name="tanggal_selesai" class="border rounded p-2" required>
    <button class="bg-teal-700 text-white rounded">Buat</button>
    <textarea name="isi" class="border rounded p-2 col-span-5" placeholder="Isi promosi"></textarea></form>
<table class="w-full bg-white rounded shadow text-sm">
@foreach($promosi as $p)<tr class="border-b"><td class="p-2">{{ $p->judul }} — {{ $p->destinasi->nama_destinasi }}</td><td>{{ $p->tanggal_mulai->format('d/m/Y') }}–{{ $p->tanggal_selesai->format('d/m/Y') }}</td><td>{{ $p->status }}</td>
<td class="flex gap-2 p-2">
@if($p->status !== 'terbit')<form method="POST" action="{{ route('admin.promosi.terbitkan', $p) }}">@csrf<button class="underline text-green-700">Terbitkan</button></form>@endif
@if($p->status === 'terbit')<form method="POST" action="{{ route('admin.promosi.akhiri', $p) }}">@csrf<button class="underline">Akhiri</button></form>@endif
<form method="POST" action="{{ route('admin.promosi.destroy', $p) }}">@csrf @method('DELETE')<button class="underline text-red-700">Hapus</button></form></td></tr>@endforeach</table>
@endsection
