@extends('layouts.app')
@section('isi')
<form onsubmit="var b=this.querySelector('button');if(b){b.disabled=true;b.textContent='Memproses...';}" method="POST" action="{{ route('daftar') }}" class="max-w-sm mx-auto bg-white p-6 rounded shadow space-y-3">
    @csrf <h1 class="text-xl font-bold">Registrasi Wisatawan</h1>
    <input name="nama" value="{{ old('nama') }}" placeholder="Nama lengkap" class="w-full border rounded p-2" required>
    <input name="email" type="email" value="{{ old('email') }}" placeholder="Email" class="w-full border rounded p-2" required>
    <input name="no_hp" value="{{ old('no_hp') }}" placeholder="No. HP" class="w-full border rounded p-2">
    <input name="password" type="password" placeholder="Kata sandi (min. 8)" class="w-full border rounded p-2" required>
    <input name="password_confirmation" type="password" placeholder="Ulangi kata sandi" class="w-full border rounded p-2" required>
    <button class="w-full bg-teal-700 text-white rounded p-2">Daftar</button>
</form>
@endsection
