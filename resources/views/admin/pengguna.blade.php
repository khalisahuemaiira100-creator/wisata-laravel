@extends('layouts.admin')
@section('konten')
<h1 class="text-xl font-bold mb-3">Pengguna & Peran</h1>
<form method="POST" action="{{ route('admin.pengguna.store') }}" class="grid grid-cols-5 gap-2 mb-4">@csrf
    <input name="nama" placeholder="Nama" class="border rounded p-2" required><input name="email" type="email" placeholder="Email" class="border rounded p-2" required>
    <input name="password" type="password" placeholder="Sandi" class="border rounded p-2" required>
    <select name="role_id" class="border rounded p-2">@foreach($roles as $r)<option value="{{ $r->id }}">{{ $r->nama_role }}</option>@endforeach</select>
    <button class="bg-teal-700 text-white rounded">Tambah</button></form>
<table class="w-full bg-white rounded shadow text-sm">
@foreach($users as $u)<tr class="border-b"><td class="p-2">
    <form method="POST" action="{{ route('admin.pengguna.update', $u) }}" class="flex gap-2">@csrf @method('PUT')
        <input name="nama" value="{{ $u->nama }}" class="border rounded p-1"><span class="p-1 flex-1">{{ $u->email }}</span>
        <select name="role_id" class="border rounded p-1">@foreach($roles as $r)<option value="{{ $r->id }}" @selected($u->role_id == $r->id)>{{ $r->nama_role }}</option>@endforeach</select>
        <button class="underline">Simpan</button></form></td>
    <td><form method="POST" action="{{ route('admin.pengguna.destroy', $u) }}" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="underline text-red-700">Hapus</button></form></td></tr>@endforeach</table>
{{ $users->links() }}
@endsection
