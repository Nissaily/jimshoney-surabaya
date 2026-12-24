<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    /**
     * Memastikan hanya admin yang dapat mengakses dashboard.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Periksa apakah pengguna sudah login
        if (!Auth::check()) {
            return redirect()->route('login.admin');
        }

        // Ambil data pengguna yang sedang login
        $user = Auth::user();

        // Periksa apakah pengguna memiliki role admin
        if (!$user || $user->role !== 'admin') {
            abort(403, 'Akses hanya untuk Admin Jimshoney Surabaya.');
        }

        // Izinkan admin mengakses halaman berikutnya
        return $next($request);
    }
}