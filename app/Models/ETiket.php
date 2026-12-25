<?php
namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ETiket extends Model
{
    use Auditable;
    protected $table = 'etiket';
    protected $fillable = ['pemesanan_id', 'kode_tiket', 'tanggal_terbit', 'digunakan_at'];
    protected function casts(): array { return ['tanggal_terbit' => 'date', 'digunakan_at' => 'datetime']; }
    public function pemesanan() { return $this->belongsTo(PemesananTiket::class, 'pemesanan_id'); }

    public static function terbitkanUntuk(PemesananTiket $p): self
    {
        return static::firstOrCreate(['pemesanan_id' => $p->id], [
            'kode_tiket' => 'ET-' . Str::upper(Str::random(10)),
            'tanggal_terbit' => today(),
        ]);
    }

    /** Dipanggil pengelola di lokasi wisata. */
    public function validasi(): bool
    {
        $p = $this->pemesanan;
        if ($this->digunakan_at || $p->status !== 'lunas') return false;
        if (!$p->tanggal_kunjungan->isToday()) return false;
        $this->update(['digunakan_at' => now()]);
        $p->update(['status' => 'selesai']);
        Popularitas::hitung($p->destinasi);
        return true;
    }

    public function cetak()
    {
        return \Barryvdh\DomPDF\Facade\Pdf::loadView('wisatawan.etiket_pdf', ['tiket' => $this->load('pemesanan.destinasi')])
            ->download("e-tiket-{$this->kode_tiket}.pdf");
    }
}
