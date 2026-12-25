<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $r)
    {
        $log = AuditLog::with('user')->when($r->tabel, fn ($q, $v) => $q->where('nama_tabel', $v))->latest()->paginate(25)->withQueryString();
        return view('admin.auditlog', compact('log'));
    }
}
