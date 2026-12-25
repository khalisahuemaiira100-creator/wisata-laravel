@extends('layouts.app')
@section('isi')
<div class="max-w-lg mx-auto bg-white p-6 rounded shadow space-y-2">
    <h1 class="text-xl font-bold">{{ $p->kode_booking }}</h1>
    <p>{{ $p->destinasi->nama_destinasi }} · {{ $p->tanggal_kunjungan->format('d M Y') }} · {{ $p->jumlah_tiket }} tiket</p>
    <p>Total: <b>Rp {{ number_format($p->total_bayar, 0, ',', '.') }}</b></p>
    <p>Status: <b class="uppercase">{{ str_replace('_', ' ', $p->status) }}</b></p>
    @if($p->status === 'menunggu_bayar')
        <p class="text-sm text-gray-500">Bayar sebelum {{ $p->kedaluwarsa_at->format('d M Y H:i') }}.</p>
        @if(!$p->pembayaran?->payment_url)
            <div class="bg-yellow-50 border border-yellow-300 rounded p-3 text-sm">Pembayaran online belum aktif. Pesanan Anda tersimpan dan menunggu verifikasi admin.</div>
            @if($simulasi)<form method="POST" action="{{ route('pemesanan.simulasi', $p) }}">@csrf<button class="w-full bg-amber-500 text-white rounded p-2">Simulasi Bayar (mode demo)</button></form>@endif
        @endif
        @if($p->pembayaran?->payment_url)<a href="{{ $p->pembayaran->payment_url }}" class="block text-center bg-teal-700 text-white rounded p-2">Bayar Sekarang</a>@endif
        <form method="POST" action="{{ route('pemesanan.batal', $p) }}">@csrf<button class="w-full border rounded p-2">Batalkan</button></form>
    @endif
    @if($p->etiket)
        <div class="border rounded p-3 mt-2">E-Tiket: <b>{{ $p->etiket->kode_tiket }}</b>
            <a href="{{ route('pemesanan.etiket', $p) }}" class="block text-center bg-teal-700 text-white rounded p-2 mt-2">Cetak E-Tiket (PDF)</a></div>
    @endif
</div>
@endsection
