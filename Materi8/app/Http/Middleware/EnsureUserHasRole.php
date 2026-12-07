<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Batasi akses halaman berdasarkan role pengguna.
     *
     * Contoh pemakaian:
     *   ->middleware('role:admin')
     *   ->middleware('role:admin,petugas')
     *
     * Laravel mengirim setiap role sebagai parameter terpisah, sehingga
     * daftar role di sini dikumpulkan dulu lalu dibandingkan dengan role pengguna.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        $roleDiizinkan = [];

        foreach ($roles as $role) {
            // Bisa berisi "admin,petugas" atau "admin" saja.
            foreach (explode(',', $role) as $satuRole) {
                $roleDiizinkan[] = trim($satuRole);
            }
        }

        if ($user === null || ! in_array($user->role, $roleDiizinkan, true)) {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        return $next($request);
    }
}
