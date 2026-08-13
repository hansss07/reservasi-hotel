<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Periksa apakah pengguna sudah login
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Periksa apakah peran pengguna sesuai
        if (Auth::user()->role !== $role) {
            return redirect('/unauthorized')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        // Jika lolos pemeriksaan, lanjutkan permintaan
        return $next($request);
    }
}
