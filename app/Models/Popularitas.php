<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Popularitas extends Model
{
    protected $table = 'popularitas';
    protected $fillable = ['destinasi_id', 'jumlah_view', 'jumlah_kunjungan', 'rata_rating', 'peringkat'];
    public function destinasi() { return $this->belongsTo(Destinasi::class); }

    /**
     * Hitung ulang skor & peringkat seluruh destinasi.
     * skor = (kunjungan * 3) + (view * 1) + (rata_rating * 10)
     */
    public static function hitung(?Destinasi $d = null): void
    {
        DB::transaction(function () use ($d) {
            $targets = $d ? collect([$d]) : Destinasi::terbit()->get();
            foreach ($targets as $dest) {
                $p = static::firstOrCreate(['destinasi_id' => $dest->id]);
                $p->update([
                    'jumlah_kunjungan' => ETiket::whereNotNull('digunakan_at')->whereHas('pemesanan', fn ($q) => $q->where('destinasi_id', $dest->id))->count(),
                    'rata_rating' => round((float) $dest->ulasan()->where('status', 'terbit')->avg('rating'), 2),
                ]);
            }
            $urut = static::query()
                ->orderByRaw('(jumlah_kunjungan*3 + jumlah_view + rata_rating*10) desc')->get();
            foreach ($urut as $i => $p) $p->update(['peringkat' => $i + 1]);
        });
    }
}
