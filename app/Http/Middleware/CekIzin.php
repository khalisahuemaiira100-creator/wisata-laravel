<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Pemakaian di route: ->middleware('izin:destinasi.kelola') */
class CekIzin
{
    public function handle(Request $request, Closure $next, string ...$izin)
    {
        $user = $request->user();
        abort_unless($user && collect($izin)->contains(fn ($k) => $user->punyaIzin($k)), 403, 'Anda tidak memiliki hak akses.');
        return $next($request);
    }
}
