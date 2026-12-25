@extends('layouts.admin')
@section('konten')
<h1 class="text-xl font-bold mb-3">Pembayaran</h1>
<table class="w-full bg-white rounded shadow text-sm"><tr class="text-left border-b"><th class="p-2">Order</th><th>Destinasi</th><th>Jumlah</th><th>Metode</th><th>Status</th><th>Verifikator</th><th></th></tr>
@foreach($pembayaran as $p)<tr class="border-b"><td class="p-2">{{ $p->order_id }}</td><td>{{ $p->pemesanan->destinasi->nama_destinasi }}</td><td>Rp {{ number_format($p->jumlah, 0, ',', '.') }}</td><td>{{ $p->metode }}</td><td>{{ $p->status }}</td><td>{{ $p->verifikator->nama ?? 'otomatis (webhook)' }}</td>
<td>@if($p->status === 'pending')<form method="POST" action="{{ route('admin.pembayaran.verifikasi', $p) }}" onsubmit="return confirm('Tandai lunas?')">@csrf<input name="catatan" placeholder="Catatan" class="border rounded p-1"><button class="underline">Verifikasi manual</button></form>@endif</td></tr>@endforeach</table>
{{ $pembayaran->links() }}
@endsection
