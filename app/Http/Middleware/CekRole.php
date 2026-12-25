<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Pemakaian di route: ->middleware('role:admin') */
class CekRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        abort_unless($request->user() && in_array($request->user()->role?->nama_role, $roles), 403);
        return $next($request);
    }
}
