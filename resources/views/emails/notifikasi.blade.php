<h2>{{ $judul }}</h2>
@if($pemesanan)
<p>Kode booking: <b>{{ $pemesanan->kode_booking }}</b><br>
Destinasi: {{ $pemesanan->destinasi->nama_destinasi }}<br>
Tanggal kunjungan: {{ $pemesanan->tanggal_kunjungan->format('d M Y') }}<br>
Jumlah tiket: {{ $pemesanan->jumlah_tiket }}<br>
Total: Rp {{ number_format($pemesanan->total_bayar, 0, ',', '.') }}<br>
Status: {{ strtoupper(str_replace('_', ' ', $pemesanan->status)) }}</p>
@if($pemesanan->etiket)<p>Kode e-tiket: <b>{{ $pemesanan->etiket->kode_tiket }}</b> (cetak PDF dari menu "Tiket Saya").</p>@endif
@endif
<p>Terima kasih telah menggunakan Wisata Interaktif.</p>
