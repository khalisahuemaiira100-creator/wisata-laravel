<?php
namespace App\Jobs;

use App\Models\Notifikasi;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class KirimEmailNotifikasi implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public int $tries = 3;
    public function __construct(public Notifikasi $notifikasi)
    {
        $this->afterCommit = true; // kirim setelah transaksi database selesai
    }
    public function handle(): void { $this->notifikasi->kirimEmail(); }
}
