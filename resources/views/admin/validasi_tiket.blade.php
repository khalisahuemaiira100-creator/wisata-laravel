@extends('layouts.admin')
@section('konten')
<form method="POST" action="{{ route('admin.tiket.validasi') }}" class="max-w-md bg-white p-6 rounded shadow space-y-3">@csrf
    <h1 class="text-xl font-bold">Validasi E-Tiket</h1>
    <input name="kode_tiket" placeholder="Kode e-tiket (ET-XXXXXXXXXX)" class="w-full border rounded p-2" required autofocus>
    <button class="bg-teal-700 text-white rounded px-4 py-2">Validasi & Catat Kunjungan</button>
</form>
@endsection
