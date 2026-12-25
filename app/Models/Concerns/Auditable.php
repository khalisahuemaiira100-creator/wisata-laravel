<?php
namespace App\Models\Concerns;

use App\Models\AuditLog;

/** Catat otomatis created/updated/deleted ke audit_log (sequence: "catat audit log"). */
trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(fn ($m) => AuditLog::catat('tambah', $m->getTable(), $m->getKey(), null, $m->getAttributes()));
        static::updated(function ($m) {
            $baru = $m->getChanges();
            unset($baru['updated_at']);
            if (!$baru) return;
            $lama = array_intersect_key($m->getOriginal(), $baru);
            AuditLog::catat('ubah', $m->getTable(), $m->getKey(), $lama, $baru);
        });
        static::deleted(fn ($m) => AuditLog::catat('hapus', $m->getTable(), $m->getKey(), $m->getAttributes(), null));
    }
}
