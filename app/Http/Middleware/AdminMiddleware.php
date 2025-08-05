<?php

namespace App\Http;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            // Pastikan nama kolom peran Anda benar ('usertype' atau 'role')
            if (Auth::user()->usertype == 'admin') {
                return $next($request);
            }
        }

        // Jika bukan admin, arahkan ke halaman lain atau tampilkan error
        return redirect('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
    }
}