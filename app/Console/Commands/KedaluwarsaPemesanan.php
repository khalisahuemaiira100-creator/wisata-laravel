<?php
namespace App\Console\Commands;

use App\Models\PemesananTiket;
use Illuminate\Console\Command;

class KedaluwarsaPemesanan extends Command
{
    protected $signature = 'pemesanan:kedaluwarsa';
    protected $description = 'Batalkan pemesanan yang tidak dibayar sampai batas waktu (melepas kuota).';

    public function handle(): int
    {
        $n = 0;
        PemesananTiket::where('status', 'menunggu_bayar')->where('kedaluwarsa_at', '<', now())->each(function ($p) use (&$n) {
            $p->update(['status' => 'batal']);
            $p->pembayaran?->update(['status' => 'kedaluwarsa']);
            $n++;
        });
        $this->info("$n pemesanan dibatalkan.");
        return self::SUCCESS;
    }
}
