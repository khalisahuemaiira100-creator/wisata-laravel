@extends('layouts.app')
@section('isi')
<div class="grid md:grid-cols-5 gap-6">
    <aside class="md:col-span-1 bg-white rounded shadow p-3 text-sm space-y-1 h-fit">
        @php($u = auth()->user())
        <a class="block p-2 rounded hover:bg-gray-100" href="{{ route('admin.dashboard') }}">Dashboard</a>
        @if($u->punyaIzin('destinasi.kelola') || $u->punyaIzin('konten.input'))<a class="block p-2 rounded hover:bg-gray-100" href="{{ route('admin.destinasi.index') }}">Destinasi</a>@endif
        @if($u->punyaIzin('kategori.kelola'))<a class="block p-2 rounded hover:bg-gray-100" href="{{ route('admin.kategori.index') }}">Kategori</a>@endif
        @if($u->punyaIzin('promosi.kelola'))<a class="block p-2 rounded hover:bg-gray-100" href="{{ route('admin.promosi.index') }}">Event & Promosi</a>@endif
        @if($u->punyaIzin('ulasan.moderasi') || $u->punyaIzin('ulasan.rekap'))<a class="block p-2 rounded hover:bg-gray-100" href="{{ route('admin.ulasan.index') }}">Ulasan</a>@endif
        @if($u->punyaIzin('pembayaran.verifikasi'))<a class="block p-2 rounded hover:bg-gray-100" href="{{ route('admin.pembayaran.index') }}">Pembayaran</a>@endif
        @if($u->punyaIzin('tiket.validasi'))<a class="block p-2 rounded hover:bg-gray-100" href="{{ route('admin.tiket.form') }}">Validasi E-Tiket</a>@endif
        @if($u->punyaIzin('pengguna.kelola'))<a class="block p-2 rounded hover:bg-gray-100" href="{{ route('admin.pengguna.index') }}">Pengguna</a>@endif
        @if($u->punyaIzin('izin.atur'))<a class="block p-2 rounded hover:bg-gray-100" href="{{ route('admin.izin.index') }}">Hak Akses</a>@endif
        @if($u->punyaIzin('auditlog.lihat'))<a class="block p-2 rounded hover:bg-gray-100" href="{{ route('admin.auditlog.index') }}">Audit Log</a>@endif
    </aside>
    <section class="md:col-span-4">@yield('konten')</section>
</div>
@endsection
