<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Batasi akses route berdasarkan role user.
 *
 * Pemakaian di route:  ->middleware('role:admin')  atau  ->middleware('role:admin,customer')
 */
class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = Auth::user();

        // Belum login -> arahkan ke halaman login
        if (! $user) {
            return redirect()->guest(route('auth'));
        }

        // Sudah login tapi role tidak sesuai -> 403 Forbidden
        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        return $next($request);
    }
}
