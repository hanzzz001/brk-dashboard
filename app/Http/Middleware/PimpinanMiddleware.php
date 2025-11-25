<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PimpinanMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Periksa apakah user login DAN role-nya 'pimpinan'
        if (Auth::check() && Auth::user()->role == 'pimpinan') {
            return $next($request);
        }

        // Periksa juga apakah user adalah 'admin' (Opsional: Jika Admin boleh akses halaman pimpinan)
        // Hapus blok if di bawah ini jika Admin TIDAK BOLEH akses halaman Pak Roni
        if (Auth::check() && Auth::user()->role == 'admin') {
            return $next($request);
        }

        // Jika bukan pimpinan (dan bukan admin), tendang keluar
        return redirect('/login')->with('error', 'Akses ditolak. Khusus Pimpinan Cabang.');
    }
}