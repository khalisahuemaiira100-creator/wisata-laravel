<?php
namespace Database\Seeders;

use App\Models\{ETiket, Destinasi, Kategori, Pembayaran, PemesananTiket, Permission, Popularitas, Promosi, Role, Ulasan, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /* ---------- Hak akses & peran ---------- */
        $izin = [
            'pengguna.kelola' => 'Kelola pengguna & peran', 'izin.atur' => 'Atur hak akses per fitur',
            'kategori.kelola' => 'Kelola kategori wisata', 'destinasi.kelola' => 'Tambah/ubah/hapus destinasi',
            'destinasi.verifikasi' => 'Verifikasi konten destinasi', 'promosi.kelola' => 'Kelola event & promosi',
            'ulasan.moderasi' => 'Moderasi ulasan', 'pembayaran.verifikasi' => 'Verifikasi pembayaran',
            'laporan.lihat' => 'Lihat grafik kunjungan', 'laporan.cetak' => 'Cetak PDF & unduh Excel',
            'auditlog.lihat' => 'Lihat audit log', 'konten.input' => 'Input konten destinasi yang dikelola',
            'ulasan.rekap' => 'Lihat rekap ulasan', 'tiket.validasi' => 'Validasi e-tiket di lokasi',
        ];
        foreach ($izin as $kode => $desk) Permission::firstOrCreate(['kode' => $kode], ['deskripsi' => $desk]);

        $admin = Role::firstOrCreate(['nama_role' => 'admin']);
        $pengelola = Role::firstOrCreate(['nama_role' => 'pengelola']);
        $wisatawan = Role::firstOrCreate(['nama_role' => 'wisatawan']);
        $admin->permissions()->sync(Permission::pluck('id'));
        $pengelola->permissions()->sync(Permission::whereIn('kode', ['konten.input', 'ulasan.rekap', 'tiket.validasi'])->pluck('id'));

        /* ---------- Pengguna (password semua: "password") ---------- */
        User::firstOrCreate(['email' => 'admin@wisata.test'], ['nama' => 'Admin Dinas Pariwisata', 'password' => 'password', 'role_id' => $admin->id]);
        $peng = User::firstOrCreate(['email' => 'pengelola@wisata.test'], ['nama' => 'Pengelola Wisata', 'password' => 'password', 'role_id' => $pengelola->id]);
        $turis = collect([
            ['wisatawan@wisata.test', 'Wisatawan Demo'], ['budi@wisata.test', 'Budi Santoso'], ['sari@wisata.test', 'Sari Wulandari'],
        ])->map(fn ($u) => User::firstOrCreate(['email' => $u[0]], ['nama' => $u[1], 'password' => 'password', 'role_id' => $wisatawan->id, 'no_hp' => '0812345678' . rand(10, 99)]));

        /* ---------- Kategori & destinasi (foto bawaan di public/images/seed) ---------- */
        $alam = Kategori::firstOrCreate(['nama_kategori' => 'Wisata Alam'], ['deskripsi' => 'Pantai, gunung, air terjun, danau']);
        $budaya = Kategori::firstOrCreate(['nama_kategori' => 'Wisata Budaya'], ['deskripsi' => 'Situs sejarah, candi & desa budaya']);

        $data = [
            ['pantai-contoh', 'Pantai Contoh', $alam, 'Pantai pasir putih dengan air jernih dan panorama matahari terbit. Cocok untuk keluarga, berenang, dan fotografi.', 'Kab. Contoh, pesisir selatan', '07.00 - 18.00', 15000, 200, -8.2231, 114.3612],
            ['gunung-kabut', 'Gunung Kabut', $alam, 'Jalur pendakian ramah pemula dengan lautan awan di pagi hari dan hutan pinus yang sejuk.', 'Kec. Pegunungan, Kab. Contoh', '05.00 - 17.00', 25000, 120, -7.9425, 112.9531],
            ['air-terjun-pelangi', 'Air Terjun Pelangi', $alam, 'Air terjun setinggi 40 meter dengan kolam alami. Saat cerah, tampak pelangi di sekitar percikan air.', 'Desa Tirta, Kab. Contoh', '08.00 - 16.30', 10000, 150, -7.8517, 112.5233],
            ['candi-lestari', 'Candi Lestari', $budaya, 'Candi berundak peninggalan abad ke-9 dengan relief kisah lokal serta pertunjukan seni tradisional tiap akhir pekan.', 'Desa Lestari, Kab. Contoh', '08.00 - 17.00', 12000, 300, -7.7520, 110.4912],
            ['danau-cermin', 'Danau Cermin', $alam, 'Danau tenang yang memantulkan perbukitan seperti cermin. Tersedia sewa perahu dan area berkemah.', 'Kec. Danau, Kab. Contoh', '06.00 - 18.00', 20000, 100, -7.6103, 111.2845],
            ['sawah-terasering-hijau', 'Sawah Terasering Hijau', $budaya, 'Hamparan sawah berundak khas desa dengan sistem irigasi tradisional. Wisatawan bisa ikut menanam padi.', 'Desa Subur, Kab. Contoh', '06.00 - 17.30', 8000, 250, -8.4095, 115.1889],
        ];
        $dest = [];
        foreach ($data as [$slug, $nama, $kat, $desk, $lok, $jam, $harga, $kuota, $lat, $lng]) {
            $d = Destinasi::updateOrCreate(['slug' => $slug], [
                'kategori_id' => $kat->id, 'pengelola_id' => $peng->id, 'nama_destinasi' => $nama, 'deskripsi' => $desk,
                'lokasi' => $lok, 'jam_buka' => $jam, 'harga_tiket' => $harga, 'kuota' => $kuota, 'status' => 'terbit',
                'gambar' => "images/seed/$slug-1.jpg",
            ]);
            if (!$d->media()->exists()) {
                foreach ([1, 2, 3] as $i) $d->media()->create(['tipe' => 'foto', 'url' => "/images/seed/$slug-$i.jpg"]);
                $d->media()->create(['tipe' => 'lokasi', 'latitude' => $lat, 'longitude' => $lng]);
            }
            $dest[] = $d;
        }

        /* ---------- Event & promosi ---------- */
        if (!Promosi::exists()) {
            Promosi::create(['destinasi_id' => $dest[3]->id, 'judul' => 'Festival Seni Candi Lestari', 'isi' => 'Pertunjukan tari dan musik tradisional setiap akhir pekan.', 'tanggal_mulai' => today()->subDays(5), 'tanggal_selesai' => today()->addDays(40), 'status' => 'terbit']);
            Promosi::create(['destinasi_id' => $dest[0]->id, 'judul' => 'Promo Liburan Akhir Tahun Pantai Contoh', 'isi' => 'Diskon tiket rombongan hingga 20%.', 'tanggal_mulai' => today()->subDays(2), 'tanggal_selesai' => today()->addDays(30), 'status' => 'terbit']);
        }

        /* ---------- Riwayat kunjungan, ulasan & popularitas contoh ---------- */
        if (!PemesananTiket::exists()) {
            $komentar = ['Tempatnya indah dan bersih, petugas ramah.', 'Pemandangan luar biasa, tiket online sangat memudahkan.', 'Cocok untuk liburan keluarga, akan kembali lagi.', 'Pengalaman seru! Sayang agak ramai di akhir pekan.', 'Sangat direkomendasikan, harga tiket terjangkau.'];
            foreach ($dest as $di => $d) {
                foreach ($turis as $ti => $u) {
                    $tgl = now()->subMonths(($di + $ti) % 6)->subDays(3 + $ti * 4)->startOfDay();
                    $jml = 1 + (($di + $ti) % 4);
                    $p = PemesananTiket::create([
                        'kode_booking' => sprintf('BK-%s-%d%d', $tgl->format('ymd'), $di, $ti) . 'X' . strtoupper(substr(md5("$di$ti"), 0, 4)),
                        'user_id' => $u->id, 'destinasi_id' => $d->id, 'nama_pemesan' => $u->nama, 'email' => $u->email, 'no_hp' => $u->no_hp,
                        'tanggal_kunjungan' => $tgl, 'jumlah_tiket' => $jml, 'total_bayar' => $d->harga_tiket * $jml, 'status' => 'selesai',
                    ]);
                    Pembayaran::create(['pemesanan_id' => $p->id, 'order_id' => $p->kode_booking . '-1', 'jumlah' => $p->total_bayar, 'metode' => 'qris',
                        'status' => 'lunas', 'dibayar_at' => $tgl->copy()->subDay()]);
                    ETiket::create(['pemesanan_id' => $p->id, 'kode_tiket' => 'ET-' . strtoupper(substr(md5($p->kode_booking), 0, 10)), 'tanggal_terbit' => $tgl->copy()->subDay(), 'digunakan_at' => $tgl->copy()->addHours(10)]);
                    Ulasan::create(['destinasi_id' => $d->id, 'user_id' => $u->id, 'rating' => 3 + (($di + $ti * 2) % 3), 'komentar' => $komentar[($di + $ti) % 5], 'status' => 'terbit']);
                }
                Popularitas::firstOrCreate(['destinasi_id' => $d->id])->update(['jumlah_view' => 40 + ($di * 37) % 90]);
            }
            Popularitas::hitung();
        }
    }
}
