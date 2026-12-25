<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

/**
 * Mengunduh foto asli berlisensi bebas (CC / domain publik) dari Wikimedia Commons
 * dan menimpa ilustrasi bawaan di public/images/seed. Jalankan: php artisan foto:unduh
 */
class UnduhFotoDestinasi extends Command
{
    protected $signature = 'foto:unduh {--jumlah=3 : jumlah foto per destinasi} {--ulang : unduh ulang semua, termasuk yang sudah ada}';
    protected $description = 'Unduh foto asli destinasi dari Wikimedia Commons (otomatis, berlisensi bebas)';

    /** slug destinasi => daftar kata kunci (dicoba berurutan sampai foto cukup; boleh diubah) */
    private array $kueri = [
        'pantai-contoh' => ['pantai pasir putih Indonesia', 'white sand beach Indonesia'],
        'gunung-kabut' => ['Gunung Bromo', 'Mount Bromo sunrise', 'Gunung Semeru', 'volcano Java Indonesia'],
        'air-terjun-pelangi' => ['Air terjun Tumpak Sewu', 'Tumpak Sewu waterfall', 'Air terjun Indonesia', 'waterfall Indonesia'],
        'candi-lestari' => ['Candi Prambanan', 'Prambanan temple', 'Candi Borobudur'],
        'danau-cermin' => ['Danau Toba', 'Lake Toba', 'danau Indonesia'],
        'sawah-terasering-hijau' => ['sawah terasering Tegallalang', 'Tegalalang rice terrace', 'rice terraces Bali', 'Jatiluwih rice terrace'],
    ];

    public function handle(): int
    {
        $jumlah = max(1, min(3, (int) $this->option('jumlah')));
        $dir = public_path('images/seed');
        $fileKredit = "$dir/KREDIT-FOTO.txt";
        $lama = is_file($fileKredit) ? array_filter(array_map('trim', file($fileKredit))) : [];
        $sudah = [];
        foreach ($lama as $l) if (preg_match('/^([a-z0-9-]+)-1\.jpg /', $l, $m)) $sudah[$m[1]] = true;
        $kreditBaru = [];
        $berhasil = 0;

        foreach ($this->kueri as $slug => $daftarKata) {
            if (isset($sudah[$slug]) && !$this->option('ulang')) { $this->line("✓ $slug sudah memakai foto asli, dilewati."); continue; }
            $this->line("→ $slug");
            $n = 0; $dipakai = [];
            foreach ($daftarKata as $q) {
                if ($n >= $jumlah) break;
                $this->line("   cari: $q");
                try { $kandidat = $this->cari($q); }
                catch (\Throwable $e) { $this->warn('   gagal terhubung: ' . $e->getMessage()); continue; }
                foreach ($kandidat as $f) {
                    if ($n >= $jumlah) break;
                    if (isset($dipakai[$f['sumber']])) continue;
                    try {
                        $res = Http::withHeaders($this->header())->timeout(60)->get($f['url']);
                        if (!$res->successful() || strlen($res->body()) < 20000) continue;
                        $n++; $dipakai[$f['sumber']] = true;
                        file_put_contents("$dir/$slug-$n.jpg", $res->body());
                        $kreditBaru[] = "$slug-$n.jpg | {$f['judul']} | oleh {$f['artis']} | {$f['lisensi']} | {$f['sumber']}";
                        $this->info("   ✔ $slug-$n.jpg");
                        usleep(700000);
                    } catch (\Throwable $e) { continue; }
                }
            }
            if ($n === 0) $this->warn('   tidak ada foto yang cocok, ilustrasi lama dipertahankan.');
            for ($i = $n + 1; $n > 0 && $i <= 3; $i++) copy("$dir/$slug-1.jpg", "$dir/$slug-$i.jpg");
            $berhasil += $n;
        }

        if ($kreditBaru) {
            $diganti = array_unique(array_map(fn ($l) => explode('-', $l, 2)[0] === '' ? '' : preg_replace('/-\d\.jpg .*/', '', $l), $kreditBaru));
            $sisa = array_filter($lama, fn ($l) => str_contains($l, '.jpg |') && !in_array(preg_replace('/-\d\.jpg .*/', '', $l), $diganti));
            $isi = array_merge(["KREDIT FOTO - semua foto dari Wikimedia Commons (lisensi bebas, wajib mencantumkan kredit)"], $sisa, $kreditBaru);
            file_put_contents($fileKredit, implode("\n", $isi) . "\n");
        }
        $this->newLine();
        $berhasil ? $this->info("Selesai: $berhasil foto baru terunduh. Muat ulang browser dengan Ctrl+F5.")
                  : $this->warn('Tidak ada foto baru. Jika masih ada destinasi berilustrasi, ubah kata kunci di file perintah ini lalu jalankan lagi.');
        return self::SUCCESS;
    }

    private function header(): array
    {
        return ['User-Agent' => 'WisataInteraktif/1.0 (proyek pendidikan; Laravel HTTP client)'];
    }

    private function cari(string $q): array
    {
        $res = Http::withHeaders($this->header())->timeout(30)->get('https://commons.wikimedia.org/w/api.php', [
            'action' => 'query', 'format' => 'json', 'generator' => 'search', 'gsrsearch' => $q . ' filetype:bitmap',
            'gsrnamespace' => 6, 'gsrlimit' => 50, 'prop' => 'imageinfo', 'iiprop' => 'url|size|mime|extmetadata', 'iiurlwidth' => 1200,
        ])->throw()->json('query.pages', []);

        usort($res, fn ($a, $b) => ($a['index'] ?? 0) <=> ($b['index'] ?? 0));
        $out = [];
        foreach ($res as $p) {
            $i = $p['imageinfo'][0] ?? null;
            if (!$i || ($i['mime'] ?? '') !== 'image/jpeg') continue;
            if (($i['width'] ?? 0) < 900 || ($i['width'] ?? 0) <= ($i['height'] ?? 0)) continue; // hanya lanskap, cukup besar
            $lisensi = $i['extmetadata']['LicenseShortName']['value'] ?? '';
            if (!preg_match('/^(CC BY|CC0|Public domain|PD)/i', $lisensi) || preg_match('/NC|ND/i', $lisensi)) continue;
            $out[] = [
                'url' => $i['thumburl'] ?? $i['url'],
                'judul' => $p['title'] ?? '',
                'artis' => trim(strip_tags($i['extmetadata']['Artist']['value'] ?? 'tidak diketahui')),
                'lisensi' => $lisensi,
                'sumber' => $i['descriptionurl'] ?? '',
            ];
        }
        return $out;
    }
}
