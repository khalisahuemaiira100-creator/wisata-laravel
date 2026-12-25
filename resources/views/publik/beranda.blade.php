@extends('layouts.app')
@section('isi')
@if($promosi->count())
<div class="bg-amber-100 border border-amber-300 rounded p-4 mb-6">
    <h2 class="font-bold mb-2">Event & Promosi</h2>
    @foreach($promosi as $p)<p>• <a class="underline" href="{{ route('destinasi.show', $p->destinasi) }}">{{ $p->judul }}</a> — {{ $p->destinasi->nama_destinasi }} ({{ $p->tanggal_mulai->format('d M') }}–{{ $p->tanggal_selesai->format('d M Y') }})</p>@endforeach
</div>
@endif

<form class="flex gap-2 mb-6" method="GET">
    <input name="q" value="{{ request('q') }}" placeholder="Cari destinasi / lokasi" class="border rounded p-2 flex-1">
    <select name="kategori" class="border rounded p-2"><option value="">Semua kategori</option>
        @foreach($kategori as $k)<option value="{{ $k->id }}" @selected(request('kategori') == $k->id)>{{ $k->nama_kategori }}</option>@endforeach
    </select>
    <button class="bg-teal-700 text-white px-4 rounded">Cari</button>
</form>

<div class="grid md:grid-cols-3 gap-6">
    <div class="md:col-span-2 grid sm:grid-cols-2 gap-4">
        @forelse($destinasi as $d)
        <a href="{{ route('destinasi.show', $d) }}" class="bg-white rounded shadow overflow-hidden hover:shadow-lg">
            <img src="{{ $d->gambar_url }}" alt="{{ $d->nama_destinasi }}" class="h-40 w-full object-cover">
            <div class="p-3"><div class="text-xs text-teal-700">{{ $d->kategori->nama_kategori }}</div>
                <div class="font-semibold">{{ $d->nama_destinasi }}</div>
                <div class="text-sm text-gray-500">{{ $d->lokasi }}</div>
                <div class="text-sm mt-1">Rp {{ number_format($d->harga_tiket, 0, ',', '.') }} · ★ {{ $d->popularitas->rata_rating ?? '-' }}</div></div>
        </a>
        @empty <p>Belum ada destinasi.</p> @endforelse
        <div class="sm:col-span-2">{{ $destinasi->links() }}</div>
    </div>
    <aside class="bg-white rounded shadow p-4 h-fit">
        <h2 class="font-bold mb-2">Destinasi Populer</h2>
        <ol id="populer" class="space-y-2 text-sm">
            @foreach($populer as $p)<li>#{{ $p['peringkat'] }} <a class="underline" href="{{ route('destinasi.show', $p['slug']) }}">{{ $p['nama'] }}</a> <span class="text-gray-500">({{ $p['view'] }} view, ★{{ $p['rating'] }})</span></li>@endforeach
        </ol>
    </aside>
</div>
@endsection

@push('script')
<script>
// Polling 4 detik: peringkat berubah tanpa memuat ulang halaman (sequence diagram destinasi populer)
setInterval(async () => {
    try {
        const r = await fetch("{{ route('populer.json') }}"); const data = await r.json();
        document.getElementById('populer').innerHTML = data.map(p =>
            `<li>#${p.peringkat} <a class="underline" href="/destinasi/${p.slug}">${p.nama}</a> <span class="text-gray-500">(${p.view} view, ★${p.rating})</span></li>`).join('');
    } catch (e) {}
}, 4000);
</script>
@endpush
