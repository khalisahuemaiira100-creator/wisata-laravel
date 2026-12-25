<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $table = 'media';
    protected $fillable = ['destinasi_id', 'tipe', 'url', 'latitude', 'longitude'];
    public function destinasi() { return $this->belongsTo(Destinasi::class); }

    public static function unggah(Destinasi $d, $file, string $tipe = 'foto'): self
    {
        $path = $file->store("destinasi/{$d->id}", 'public');
        return static::create(['destinasi_id' => $d->id, 'tipe' => $tipe, 'url' => Storage::url($path)]);
    }

    /** Data untuk peta interaktif (Leaflet/Google Maps) */
    public function tampilkanPeta(): array
    {
        return ['lat' => (float) $this->latitude, 'lng' => (float) $this->longitude, 'nama' => $this->destinasi->nama_destinasi];
    }
}
