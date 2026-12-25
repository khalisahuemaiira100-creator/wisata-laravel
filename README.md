# Sistem Informasi Wisata Interaktif Berbasis Web (Laravel)

Kode ini dibuat mengikuti **Rancangan_Sistem.drawio** (ERD, DFD, Use Case, Activity, Class Diagram, 3 Sequence Diagram).
Berupa *overlay* di atas proyek Laravel 11/12 baru: salin folder `app`, `database`, `routes`, `resources`, `bootstrap`.

## Isi paket
- `html/` — halaman statis siap buka (klik dua kali `index.html`, tanpa internet/server): beranda, 6 halaman detail destinasi, pesan tiket, login, daftar, tiket saya, panel admin.
- `public/images/seed/` — 18 foto (6 destinasi x 3 foto) + `placeholder.jpg`. Sudah terhubung ke data awal, tidak perlu menambah gambar manual.
- `database/sql/wisata.sql` — struktur + data contoh lengkap (6 destinasi, ulasan, promosi, riwayat kunjungan).
- Sisanya: kode Laravel (app, routes, resources/views, migrations, seeders).

## Foto asli otomatis
Ilustrasi bawaan bisa diganti foto asli (lisensi bebas, dari Wikimedia Commons) dengan satu perintah:
```
php artisan foto:unduh
```
Butuh internet. Daftar kredit fotografer tersimpan di `public/images/seed/KREDIT-FOTO.txt`. Kata kunci pencarian bisa diubah di `app/Console/Commands/UnduhFotoDestinasi.php`.

## Kebutuhan
PHP 8.2+, Composer, MySQL/MariaDB, Laravel **11 atau 12** (bukan 10).

## Database: pilih salah satu
- **Cara A (disarankan):** `php artisan migrate --seed`
- **Cara B:** impor `database/sql/wisata.sql` lewat phpMyAdmin/HeidiSQL (sudah berisi struktur + data awal). Jangan dipakai bersamaan dengan Cara A.

## Instalasi
```bash
composer create-project laravel/laravel wisata && cd wisata
composer require barryvdh/laravel-dompdf maatwebsite/excel

# salin isi folder zip ini ke dalam proyek (timpa bootstrap/app.php & routes/web.php, routes/console.php)
# salin juga folder config (berisi midtrans.php); isi .env mengikuti env_tambahan.txt

# (Laravel 11+ sudah menyertakan tabel jobs di migrasi bawaan)
php artisan migrate --seed
php artisan storage:link
php artisan queue:work          # kirim email di background
php artisan schedule:work       # batalkan pemesanan kedaluwarsa tiap 5 menit
php artisan serve
```
Webhook Midtrans (sandbox): isi *Payment Notification URL* dengan `https://DOMAIN-ANDA/webhook/pembayaran`
(saat lokal pakai ngrok / cloudflared).

Catatan: gambar adalah ilustrasi yang dibuat otomatis (bukan foto asli). Ganti dengan foto asli lewat menu Destinasi di panel admin.

Akun demo (password: `password`): `admin@wisata.test`, `pengelola@wisata.test`, `wisatawan@wisata.test`

## Pemetaan diagram -> kode
| Diagram | Kode |
|---|---|
| Class: Permission *-* Role, Role 1-* User | `Permission`, `Role`, `User`, tabel pivot `permission_role`, middleware `izin:` & `role:` |
| Class: User -> AuditLog / Notifikasi | `AuditLog::catat()` + trait `Auditable`; `Notifikasi::antrekan()` + `KirimEmailNotifikasi` job |
| Class: Kategori 1-* Destinasi | `Kategori`, `Destinasi` (`cekKuota`, `publikasikan`) |
| Class: Destinasi 1-* Media/Ulasan/Promosi, 1-0..1 Popularitas | `Media`, `Ulasan`, `Promosi`, `Popularitas::hitung()` |
| Class: Pemesanan 1-0..1 Pembayaran / ETiket | `PemesananTiket::pesan/batalkan`, `Pembayaran::buatTagihan/terimaWebhook`, `ETiket::validasi/cetak` |
| ERD: Admin memverifikasi Pembayaran | kolom `pembayaran.verified_by`, `Admin\PembayaranController` |
| Sequence 8: pemesanan & pembayaran | `Wisatawan\PemesananController` -> `PaymentGateway` -> `PaymentWebhookController` (verifikasi signature, lunas, audit log, email antrean) |
| Sequence 9: rating | `Ulasan::kirim()` (validasi 1-5 & e-tiket terpakai, audit log, hitung peringkat) |
| Sequence 10: destinasi populer | `BerandaController::show` (tolak jika belum terbit, abaikan view ganda, simpan view, hitung ulang) + polling 4 detik `/api/populer` |
| Activity: Pengelola validasi e-tiket | `Pengelola\TiketController` |
| Use case Admin: grafik, PDF, Excel, audit log, moderasi, promosi | `Admin\*Controller`, `DestinasiExport`, view `laporan/destinasi_pdf` |

## Catatan
- Penyesuaian dari diagram: `password_hash` -> `password` (konvensi Laravel); `Popularitas` ditambah kolom `jumlah_view` (sequence 10 menyimpan view); `ETiket` ditambah `digunakan_at` (syarat "e-tiket terpakai" pada rating); `Destinasi.slug` untuk URL.
- Query grafik memakai `DATE_FORMAT` (MySQL/MariaDB). Untuk SQLite/PostgreSQL ganti fungsi tanggalnya.
- Tampilan sengaja minimal (Tailwind CDN); sesuaikan dengan desain Anda.
