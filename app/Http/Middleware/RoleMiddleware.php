<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Pastikan user sudah login
        if (!Auth::check()) {
            return redirect('login');
        }

        // 2. Ambil role dari user yang sedang login
        $userRole = $request->user()->role;

        // 3. Periksa apakah role user ada di dalam daftar role yang diizinkan
        if (in_array($userRole, $roles)) {
            // JIKA DIIZINKAN, Lanjutkan ke tujuan berikutnya (Controller/View)
            return $next($request);
        }

        // 4. JIKA TIDAK DIIZINKAN, Hentikan dengan halaman error
        abort(403, 'ANDA TIDAK MEMILIKI HAK AKSES.');
    }
}
