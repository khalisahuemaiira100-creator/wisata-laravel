@extends('layouts.app')
@section('isi')
<form onsubmit="var b=this.querySelector('button');if(b){b.disabled=true;b.textContent='Memproses...';}" method="POST" action="{{ route('pemesanan.store', $d) }}" class="max-w-lg mx-auto bg-white p-6 rounded shadow space-y-3">
    @csrf <h1 class="text-xl font-bold">Pesan Tiket — {{ $d->nama_destinasi }}</h1>
    <label class="block text-sm">Tanggal kunjungan<input type="date" name="tanggal_kunjungan" min="{{ today()->toDateString() }}" value="{{ old('tanggal_kunjungan') }}" class="w-full border rounded p-2" required></label>
    <label class="block text-sm">Jumlah tiket<input type="number" name="jumlah_tiket" min="1" max="20" value="{{ old('jumlah_tiket', 1) }}" class="w-full border rounded p-2" required></label>
    <input name="nama_pemesan" value="{{ old('nama_pemesan', auth()->user()->nama) }}" placeholder="Nama pemesan" class="w-full border rounded p-2">
    <input name="email" type="email" value="{{ old('email', auth()->user()->email) }}" placeholder="Email" class="w-full border rounded p-2">
    <input name="no_hp" value="{{ old('no_hp', auth()->user()->no_hp) }}" placeholder="No. HP" class="w-full border rounded p-2">
    <p class="text-sm text-gray-500">Harga Rp {{ number_format($d->harga_tiket, 0, ',', '.') }} / tiket. Pembayaran lewat halaman gateway.</p>
    <button class="w-full bg-teal-700 text-white rounded p-2">Pesan & Bayar</button>
</form>
@endsection
