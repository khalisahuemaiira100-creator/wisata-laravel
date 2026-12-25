<?php
namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    use Auditable;
    protected $table = 'ulasan';
    protected $fillable = ['destinasi_id', 'user_id', 'rating', 'komentar', 'status'];
    public function destinasi() { return $this->belongsTo(Destinasi::class); }
    public function user() { return $this->belongsTo(User::class); }

    /** Sequence rating 8-10: validasi (rating 1-5 & e-tiket terpakai), simpan, hitung ulang peringkat. */
    public static function kirim(User $user, Destinasi $d, int $rating, ?string $komentar): self
    {
        if ($rating < 1 || $rating > 5) throw new \DomainException('Rating harus 1 sampai 5.');
        $pernahBerkunjung = ETiket::whereNotNull('digunakan_at')
            ->whereHas('pemesanan', fn ($q) => $q->where('user_id', $user->id)->where('destinasi_id', $d->id))->exists();
        if (!$pernahBerkunjung) throw new \DomainException('Ulasan hanya untuk wisatawan yang e-tiketnya sudah digunakan.');

        $u = static::updateOrCreate(
            ['destinasi_id' => $d->id, 'user_id' => $user->id],
            ['rating' => $rating, 'komentar' => $komentar, 'status' => 'terbit']
        );
        Popularitas::hitung($d);
        return $u;
    }

    public function moderasi(string $status): void
    {
        $this->update(['status' => $status]); // terbit | disembunyikan
        Popularitas::hitung($this->destinasi);
    }
}
