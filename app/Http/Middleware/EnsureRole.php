<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Role gate. CATATAN: scaffold ini belum memasang scaffolding autentikasi.
 * Bila user terautentikasi, peran (users.role) dicek; bila belum login,
 * middleware meloloskan (mode demo). Pasang auth + pasang middleware ini
 * pada route admin/petugas sebelum produksi.
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = Auth::user();

        if ($user === null) {
            // Mode demo tanpa auth. JANGAN pakai ini di produksi.
            return $next($request);
        }

        $role = $user->getAttribute('role') ?? 'peminjam';

        if (! empty($roles) && ! in_array($role, $roles, true)) {
            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}
