<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $table = 'audit_log';
    protected $fillable = ['user_id', 'aksi', 'nama_tabel', 'record_id', 'data_lama', 'data_baru'];
    protected function casts(): array { return ['data_lama' => 'array', 'data_baru' => 'array']; }
    public function user() { return $this->belongsTo(User::class); }

    public static function catat(string $aksi, string $tabel, $recordId = null, $lama = null, $baru = null): void
    {
        static::create([
            'user_id' => auth()->id(), 'aksi' => $aksi, 'nama_tabel' => $tabel, 'record_id' => $recordId,
            'data_lama' => $lama ? collect($lama)->except(['password', 'remember_token'])->all() : null,
            'data_baru' => $baru ? collect($baru)->except(['password', 'remember_token'])->all() : null,
        ]);
    }
}
