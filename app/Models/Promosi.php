<?php
namespace App\Models;
use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;

class Promosi extends Model
{
    use Auditable;
    protected $table = 'promosi';
    protected $fillable = ['destinasi_id', 'judul', 'isi', 'tanggal_mulai', 'tanggal_selesai', 'status'];
    protected function casts(): array { return ['tanggal_mulai' => 'date', 'tanggal_selesai' => 'date']; }
    public function destinasi() { return $this->belongsTo(Destinasi::class); }

    public function scopeAktif($q)
    {
        return $q->where('status', 'terbit')->whereDate('tanggal_mulai', '<=', today())->whereDate('tanggal_selesai', '>=', today());
    }
    public function terbitkan(): void { $this->update(['status' => 'terbit']); }
    public function akhiri(): void { $this->update(['status' => 'berakhir']); }
}
