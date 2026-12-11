<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Restricts a route group to users whose role is "admin" (staff are blocked). */
class AdminRole
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless($request->user()?->isAdmin(), 403, 'Admins only.');
        return $next($request);
    }
}
