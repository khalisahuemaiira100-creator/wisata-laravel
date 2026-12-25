<?php
namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Destinasi extends Model
{
    use Auditable;
    protected $table = 'destinasi';
    protected $fillable = ['kategori_id', 'pengelola_id', 'nama_destinasi', 'slug', 'deskripsi', 'lokasi',
        'jam_buka', 'gambar', 'peta_embed', 'harga_tiket', 'kuota', 'status'];
    protected function casts(): array { return ['harga_tiket' => 'decimal:2']; }

    protected static function booted(): void
    {
        static::saving(function ($d) {
            if (!$d->slug) $d->slug = Str::slug($d->nama_destinasi) . '-' . Str::lower(Str::random(4));
        });
    }
    public function getRouteKeyName() { return 'slug'; }

    public function kategori() { return $this->belongsTo(Kategori::class); }
    public function pengelola() { return $this->belongsTo(User::class, 'pengelola_id'); }
    public function media() { return $this->hasMany(Media::class); }
    public function pemesanan() { return $this->hasMany(PemesananTiket::class); }
    public function ulasan() { return $this->hasMany(Ulasan::class); }
    public function popularitas() { return $this->hasOne(Popularitas::class); }
    public function promosi() { return $this->hasMany(Promosi::class); }

    /** URL gambar utama: mendukung gambar bawaan (public/images/...) dan unggahan (storage). */
    public function getGambarUrlAttribute(): string
    {
        if (!$this->gambar) return asset('images/placeholder.jpg');
        return str_starts_with($this->gambar, 'images/') ? asset($this->gambar) : asset('storage/' . $this->gambar);
    }

    public function scopeTerbit($q) { return $q->where('status', 'terbit'); }

    /** Sisa kuota pada tanggal tertentu (pesanan lunas + menunggu bayar yang belum kedaluwarsa). */
    public function sisaKuota(string $tanggal): int
    {
        $terpakai = $this->pemesanan()
            ->whereDate('tanggal_kunjungan', $tanggal)
            ->where(fn ($q) => $q->whereIn('status', ['lunas', 'selesai'])
                ->orWhere(fn ($w) => $w->where('status', 'menunggu_bayar')->where('kedaluwarsa_at', '>', now())))
            ->sum('jumlah_tiket');
        return max(0, $this->kuota - (int) $terpakai);
    }

    public function cekKuota(string $tanggal, int $jumlah): bool { return $this->sisaKuota($tanggal) >= $jumlah; }

    public function publikasikan(): void { $this->update(['status' => 'terbit']); }
}
