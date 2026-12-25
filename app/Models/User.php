<?php
namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable, Auditable;

    protected $fillable = ['nama', 'email', 'password', 'role_id', 'no_hp'];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array { return ['email_verified_at' => 'datetime', 'password' => 'hashed']; }

    public function role() { return $this->belongsTo(Role::class); }
    public function destinasiDikelola() { return $this->hasMany(Destinasi::class, 'pengelola_id'); }
    public function pemesanan() { return $this->hasMany(PemesananTiket::class); }
    public function ulasan() { return $this->hasMany(Ulasan::class); }
    public function notifikasi() { return $this->hasMany(Notifikasi::class); }
    public function auditLog() { return $this->hasMany(AuditLog::class); }

    public function adalah(string $role): bool { return $this->role?->nama_role === $role; }
    public function punyaIzin(string $kode): bool { return (bool) $this->role?->punyaIzin($kode); }
}
