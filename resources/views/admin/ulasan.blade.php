@extends('layouts.admin')
@section('konten')
<h1 class="text-xl font-bold mb-3">Ulasan & Rating</h1>
<table class="w-full bg-white rounded shadow text-sm"><tr class="text-left border-b"><th class="p-2">Destinasi</th><th>Wisatawan</th><th>Rating</th><th>Komentar</th><th>Status</th><th></th></tr>
@foreach($ulasan as $u)<tr class="border-b"><td class="p-2">{{ $u->destinasi->nama_destinasi }}</td><td>{{ $u->user->nama }}</td><td>{{ $u->rating }}★</td><td>{{ $u->komentar }}</td><td>{{ $u->status }}</td>
<td>@if(auth()->user()->punyaIzin('ulasan.moderasi'))<form method="POST" action="{{ route('admin.ulasan.moderasi', $u) }}">@csrf @method('PATCH')
<input type="hidden" name="status" value="{{ $u->status === 'terbit' ? 'disembunyikan' : 'terbit' }}"><button class="underline">{{ $u->status === 'terbit' ? 'Sembunyikan' : 'Tampilkan' }}</button></form>@endif</td></tr>@endforeach</table>
{{ $ulasan->links() }}
@endsection
