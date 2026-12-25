@extends('layouts.admin')
@section('konten')
<div class="grid grid-cols-3 gap-4 mb-6 text-center">
    <div class="bg-white rounded shadow p-4"><div class="text-2xl font-bold">{{ $ringkas['destinasi'] }}</div>Destinasi</div>
    <div class="bg-white rounded shadow p-4"><div class="text-2xl font-bold">{{ $ringkas['pemesanan'] }}</div>Pemesanan</div>
    <div class="bg-white rounded shadow p-4"><div class="text-2xl font-bold">Rp {{ number_format($ringkas['pendapatan'], 0, ',', '.') }}</div>Pendapatan</div>
</div>
<div class="bg-white rounded shadow p-4 mb-6"><h2 class="font-bold mb-2">Grafik Kunjungan (tiket)</h2><canvas id="grafik" height="90"></canvas></div>
<div class="bg-white rounded shadow p-4"><h2 class="font-bold mb-2">Destinasi Populer</h2>
    <table class="w-full text-sm"><tr class="text-left"><th>#</th><th>Destinasi</th><th>View</th><th>Kunjungan</th><th>Rating</th></tr>
    @foreach($populer as $p)<tr><td>{{ $p->peringkat }}</td><td>{{ $p->destinasi->nama_destinasi }}</td><td>{{ $p->jumlah_view }}</td><td>{{ $p->jumlah_kunjungan }}</td><td>{{ $p->rata_rating }}</td></tr>@endforeach</table>
    @if(auth()->user()->punyaIzin('laporan.cetak'))
    <div class="mt-3 flex gap-2"><a class="bg-teal-700 text-white px-3 py-1 rounded" href="{{ route('admin.laporan.pdf') }}">Cetak PDF</a>
        <a class="border px-3 py-1 rounded" href="{{ route('admin.laporan.excel') }}">Unduh Excel</a></div>@endif
</div>
@endsection
@push('script')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('grafik'), { type: 'bar',
  data: { labels: @json($grafik->keys()), datasets: [{ label: 'Tiket', data: @json($grafik->values()), backgroundColor: '#0f766e' }] } });
</script>
@endpush
