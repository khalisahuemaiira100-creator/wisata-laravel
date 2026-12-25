@extends('layouts.app')
@section('isi')
<form onsubmit="var b=this.querySelector('button');if(b){b.disabled=true;b.textContent='Memproses...';}" method="POST" action="{{ route('ulasan.store', $d) }}" class="max-w-lg mx-auto bg-white p-6 rounded shadow space-y-3">
    @csrf <h1 class="text-xl font-bold">Ulasan — {{ $d->nama_destinasi }}</h1>
    <select name="rating" class="w-full border rounded p-2" required>
        @for($i = 5; $i >= 1; $i--)<option value="{{ $i }}" @selected(old('rating', $ulasan->rating ?? 5) == $i)>{{ str_repeat('★', $i) }} ({{ $i }})</option>@endfor
    </select>
    <textarea name="komentar" rows="4" class="w-full border rounded p-2" placeholder="Komentar">{{ old('komentar', $ulasan->komentar ?? '') }}</textarea>
    <button class="w-full bg-teal-700 text-white rounded p-2">Kirim</button>
</form>
@endsection
