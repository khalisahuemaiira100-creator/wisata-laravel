@extends('layouts.admin')
@section('konten')
<div class="flex justify-between mb-3"><h1 class="text-xl font-bold">Destinasi</h1><a href="{{ route('admin.destinasi.create') }}" class="bg-teal-700 text-white px-3 py-1 rounded">+ Tambah</a></div>
<table class="w-full bg-white rounded shadow text-sm"><tr class="text-left border-b"><th class="p-2">Nama</th><th>Kategori</th><th>Pengelola</th><th>Status</th><th></th></tr>
@foreach($destinasi as $d)<tr class="border-b"><td class="p-2">{{ $d->nama_destinasi }}</td><td>{{ $d->kategori->nama_kategori }}</td><td>{{ $d->pengelola->nama ?? '-' }}</td><td>{{ $d->status }}</td>
<td class="flex gap-2 p-2"><a class="underline" href="{{ route('admin.destinasi.edit', $d) }}">Ubah</a>
@if(auth()->user()->punyaIzin('destinasi.verifikasi') && $d->status !== 'terbit')<form method="POST" action="{{ route('admin.destinasi.verifikasi', $d) }}">@csrf<button class="underline text-green-700">Terbitkan</button></form>@endif
@if(auth()->user()->punyaIzin('destinasi.kelola'))<form method="POST" action="{{ route('admin.destinasi.destroy', $d) }}" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="underline text-red-700">Hapus</button></form>@endif
</td></tr>@endforeach</table>{{ $destinasi->links() }}
@endsection
