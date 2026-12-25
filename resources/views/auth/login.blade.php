@extends('layouts.app')
@section('isi')
<form onsubmit="var b=this.querySelector('button');if(b){b.disabled=true;b.textContent='Memproses...';}" method="POST" action="{{ route('login') }}" class="max-w-sm mx-auto bg-white p-6 rounded shadow space-y-3">
    @csrf <h1 class="text-xl font-bold">Masuk</h1>
    <input name="email" type="email" value="{{ old('email') }}" placeholder="Email" class="w-full border rounded p-2" required>
    <input name="password" type="password" placeholder="Kata sandi" class="w-full border rounded p-2" required>
    <label class="text-sm"><input type="checkbox" name="ingat" value="1"> Ingat saya</label>
    <button class="w-full bg-teal-700 text-white rounded p-2">Masuk</button>
</form>
@endsection
