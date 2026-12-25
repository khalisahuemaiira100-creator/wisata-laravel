@extends('layouts.admin')
@section('konten')
<h1 class="text-xl font-bold mb-3">Audit Log</h1>
<table class="w-full bg-white rounded shadow text-xs"><tr class="text-left border-b"><th class="p-2">Waktu</th><th>User</th><th>Aksi</th><th>Tabel</th><th>ID</th><th>Data lama</th><th>Data baru</th></tr>
@foreach($log as $l)<tr class="border-b align-top"><td class="p-2">{{ $l->created_at->format('d/m/Y H:i') }}</td><td>{{ $l->user->nama ?? 'sistem' }}</td><td>{{ $l->aksi }}</td><td>{{ $l->nama_tabel }}</td><td>{{ $l->record_id }}</td>
<td><pre class="whitespace-pre-wrap">{{ json_encode($l->data_lama, JSON_UNESCAPED_UNICODE) }}</pre></td><td><pre class="whitespace-pre-wrap">{{ json_encode($l->data_baru, JSON_UNESCAPED_UNICODE) }}</pre></td></tr>@endforeach</table>
{{ $log->links() }}
@endsection
