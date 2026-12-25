@extends('layouts.app')
@section('judul', $d->nama_destinasi)
@section('isi')
<div class="grid md:grid-cols-3 gap-6">
    <div class="md:col-span-2 space-y-4">
        <h1 class="text-2xl font-bold">{{ $d->nama_destinasi }}</h1>
        <div class="text-sm text-gray-500">{{ $d->kategori->nama_kategori }} · {{ $d->lokasi }} · Buka {{ $d->jam_buka }}</div>
        <img src="{{ $d->gambar_url }}" alt="{{ $d->nama_destinasi }}" class="rounded w-full max-h-96 object-cover">
        <p>{{ $d->deskripsi }}</p>

        <div class="grid grid-cols-3 gap-2">
            @foreach($d->media->where('tipe', 'foto') as $m)<img src="{{ $m->url }}" class="rounded h-28 w-full object-cover">@endforeach
        </div>
        @foreach($d->media->where('tipe', 'video') as $m)<a class="underline text-teal-700" href="{{ $m->url }}" target="_blank">Tonton video</a>@endforeach

        @if($d->peta_embed)<div class="rounded overflow-hidden">{!! $d->peta_embed !!}</div>
        @elseif($loc = $d->media->firstWhere('tipe', 'lokasi'))
            <iframe class="w-full h-72 rounded" src="https://www.openstreetmap.org/export/embed.html?marker={{ $loc->latitude }},{{ $loc->longitude }}&bbox={{ $loc->longitude-0.01 }},{{ $loc->latitude-0.01 }},{{ $loc->longitude+0.01 }},{{ $loc->latitude+0.01 }}"></iframe>
        @endif

        <h2 class="text-lg font-bold pt-4">Ulasan ({{ $d->popularitas->rata_rating ?? 0 }} ★)</h2>
        @forelse($ulasan as $u)
            <div class="bg-white rounded shadow p-3"><b>{{ $u->user->nama }}</b> — {{ str_repeat('★', $u->rating) }}<p class="text-sm">{{ $u->komentar }}</p></div>
        @empty <p class="text-gray-500">Belum ada ulasan.</p> @endforelse
        {{ $ulasan->links() }}
    </div>
    <aside class="space-y-4">
        <div class="bg-white rounded shadow p-4">
            <div class="text-2xl font-bold">Rp {{ number_format($d->harga_tiket, 0, ',', '.') }}</div>
            <div class="text-sm text-gray-500 mb-3">per tiket · kuota {{ $d->kuota }}/hari</div>
            @auth
                @if(auth()->user()->adalah('wisatawan'))
                    <a href="{{ route('pemesanan.create', $d) }}" class="block text-center bg-teal-700 text-white rounded p-2">Pesan Tiket</a>
                    <a href="{{ route('ulasan.create', $d) }}" class="block text-center border rounded p-2 mt-2">Beri Ulasan</a>
                @endif
            @else <a href="{{ route('login') }}" class="block text-center bg-teal-700 text-white rounded p-2">Masuk untuk memesan</a> @endauth
        </div>
        <div class="bg-white rounded shadow p-4">
            <h2 class="font-bold mb-2">Rekomendasi Populer</h2>
            @foreach($populer as $p)<div class="text-sm">#{{ $p['peringkat'] }} <a class="underline" href="{{ route('destinasi.show', $p['slug']) }}">{{ $p['nama'] }}</a></div>@endforeach
        </div>
    </aside>
</div>
@endsection
