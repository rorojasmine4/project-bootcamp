<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Membatasi akses dashboard berdasarkan role pengguna (konveksi/umkm/admin).
 * Daftarkan di app/Http/Kernel.php sebagai alias 'role' lalu gunakan
 * middleware('role:konveksi'), middleware('role:umkm'), dst pada route.
 */
class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $userRole = $request->user()?->role?->name;

        if ($userRole !== $role) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
