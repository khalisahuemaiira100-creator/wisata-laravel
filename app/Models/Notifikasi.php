<?php
namespace App\Models;

use App\Jobs\KirimEmailNotifikasi;
use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';
    protected $fillable = ['user_id', 'jenis', 'status_kirim', 'payload'];
    protected function casts(): array { return ['payload' => 'array']; }
    public function user() { return $this->belongsTo(User::class); }

    /** Masukkan ke antrean (queue) lalu kirim email di background. */
    public static function antrekan(User $user, string $jenis, array $payload = []): self
    {
        $n = static::create(['user_id' => $user->id, 'jenis' => $jenis, 'payload' => $payload]);
        KirimEmailNotifikasi::dispatch($n);
        return $n;
    }

    public function kirimEmail(): void
    {
        try {
            \Mail::to($this->user->email)->send(new \App\Mail\NotifikasiMail($this));
            $this->update(['status_kirim' => 'terkirim']);
        } catch (\Throwable $e) {
            $this->update(['status_kirim' => 'gagal']);
            throw $e;
        }
    }
}
