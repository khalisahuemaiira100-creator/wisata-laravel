@extends('layouts.app')
@section('isi')
<h1 class="text-xl font-bold mb-4">Riwayat & Status Tiket</h1>
<div class="bg-white rounded shadow divide-y">
@forelse($pemesanan as $p)
    <a href="{{ route('pemesanan.show', $p) }}" class="flex justify-between p-3 hover:bg-gray-50">
        <span>{{ $p->kode_booking }} — {{ $p->destinasi->nama_destinasi }} ({{ $p->tanggal_kunjungan->format('d M Y') }})</span>
        <span class="uppercase text-sm">{{ str_replace('_', ' ', $p->status) }}</span></a>
@empty <p class="p-3">Belum ada pemesanan.</p> @endforelse
</div>{{ $pemesanan->links() }}
@endsection
