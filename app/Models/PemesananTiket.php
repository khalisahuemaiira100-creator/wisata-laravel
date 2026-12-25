<?php
namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PemesananTiket extends Model
{
    use Auditable;
    protected $table = 'pemesanan_tiket';
    protected $fillable = ['kode_booking', 'user_id', 'destinasi_id', 'nama_pemesan', 'email', 'no_hp',
        'tanggal_kunjungan', 'jumlah_tiket', 'total_bayar', 'status', 'kedaluwarsa_at'];
    protected function casts(): array
    {
        return ['tanggal_kunjungan' => 'date', 'kedaluwarsa_at' => 'datetime', 'total_bayar' => 'decimal:2'];
    }

    public function user() { return $this->belongsTo(User::class); }
    public function destinasi() { return $this->belongsTo(Destinasi::class); }
    public function pembayaran() { return $this->hasOne(Pembayaran::class, 'pemesanan_id'); }
    public function etiket() { return $this->hasOne(ETiket::class, 'pemesanan_id'); }

    /** Sequence 1-4: cek kuota & simpan dengan status "Menunggu bayar" (atomik, anti overbooking). */
    public static function pesan(User $user, Destinasi $d, array $data): self
    {
        return DB::transaction(function () use ($user, $d, $data) {
            $d = Destinasi::whereKey($d->id)->lockForUpdate()->first();
            if (!$d->cekKuota($data['tanggal_kunjungan'], $data['jumlah_tiket'])) {
                throw new \DomainException('Kuota tiket pada tanggal tersebut tidak mencukupi.');
            }
            return static::create([
                'kode_booking' => 'BK-' . now()->format('ymd') . '-' . Str::upper(Str::random(5)),
                'user_id' => $user->id,
                'destinasi_id' => $d->id,
                'nama_pemesan' => $data['nama_pemesan'] ?? $user->nama,
                'email' => $data['email'] ?? $user->email,
                'no_hp' => $data['no_hp'] ?? $user->no_hp,
                'tanggal_kunjungan' => $data['tanggal_kunjungan'],
                'jumlah_tiket' => $data['jumlah_tiket'],
                'total_bayar' => $d->harga_tiket * $data['jumlah_tiket'],
                'status' => 'menunggu_bayar',
                'kedaluwarsa_at' => now()->addHours(2),
            ]);
        });
    }

    public function batalkan(): void
    {
        if ($this->status !== 'menunggu_bayar') throw new \DomainException('Hanya pesanan belum dibayar yang dapat dibatalkan.');
        $this->update(['status' => 'batal']);
        $this->pembayaran?->update(['status' => 'gagal']);
    }
}
