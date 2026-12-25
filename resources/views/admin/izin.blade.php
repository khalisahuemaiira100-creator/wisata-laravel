@extends('layouts.admin')
@section('konten')
<h1 class="text-xl font-bold mb-3">Hak Akses per Fitur</h1>
<div class="grid md:grid-cols-2 gap-4">
@foreach($roles->where('nama_role', '!=', 'admin') as $role)
<form method="POST" action="{{ route('admin.izin.update', $role) }}" class="bg-white rounded shadow p-4">@csrf @method('PUT')
    <h2 class="font-bold mb-2 capitalize">{{ $role->nama_role }}</h2>
    @foreach($permissions as $p)<label class="block text-sm"><input type="checkbox" name="permissions[]" value="{{ $p->id }}" @checked($role->permissions->contains($p->id))> {{ $p->deskripsi }} <span class="text-gray-400">({{ $p->kode }})</span></label>@endforeach
    <button class="mt-3 bg-teal-700 text-white px-3 py-1 rounded">Simpan</button></form>
@endforeach</div>
@endsection
