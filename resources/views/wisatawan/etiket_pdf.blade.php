<!DOCTYPE html><html><head><meta charset="utf-8"><style>body{font-family:DejaVu Sans,sans-serif}.box{border:2px dashed #0f766e;padding:20px}</style></head><body>
<div class="box">
    <h2>E-TIKET — {{ $tiket->pemesanan->destinasi->nama_destinasi }}</h2>
    <p>Kode tiket: <b style="font-size:20px">{{ $tiket->kode_tiket }}</b></p>
    <p>Pemesan: {{ $tiket->pemesanan->nama_pemesan }}</p>
    <p>Tanggal kunjungan: {{ $tiket->pemesanan->tanggal_kunjungan->format('d M Y') }}</p>
    <p>Jumlah tiket: {{ $tiket->pemesanan->jumlah_tiket }}</p>
    <p>Kode booking: {{ $tiket->pemesanan->kode_booking }}</p>
    <small>Tunjukkan e-tiket ini kepada petugas di lokasi. Terbit: {{ $tiket->tanggal_terbit->format('d M Y') }}</small>
</div></body></html>
