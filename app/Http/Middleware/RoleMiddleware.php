<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    // Meloloskan request hanya jika role pengguna sama dengan role yang ditulis di route,
    // misalnya middleware('role:admin')
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if ($request->user()->role !== $role){
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini '.$role.'.'); // role tidak cocok akan ditolak oleh 403
        }
        return $next($request); // jika role cocok boleh masuk ke route
    }
}
