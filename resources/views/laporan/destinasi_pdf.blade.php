<!DOCTYPE html><html><head><meta charset="utf-8"><style>body{font-family:DejaVu Sans,sans-serif;font-size:12px}table{border-collapse:collapse;width:100%}td,th{border:1px solid #444;padding:4px}</style></head><body>
<h2>Laporan Destinasi & Promosi Wisata</h2><p>Dicetak: {{ $tanggal->format('d M Y H:i') }}</p>
<table><tr><th>#</th><th>Destinasi</th><th>Kategori</th><th>View</th><th>Kunjungan</th><th>Rating</th></tr>
@foreach($data as $d)<tr><td>{{ $d->popularitas->peringkat ?? '-' }}</td><td>{{ $d->nama_destinasi }}</td><td>{{ $d->kategori->nama_kategori }}</td>
<td>{{ $d->popularitas->jumlah_view ?? 0 }}</td><td>{{ $d->popularitas->jumlah_kunjungan ?? 0 }}</td><td>{{ $d->popularitas->rata_rating ?? 0 }}</td></tr>@endforeach
</table></body></html>
