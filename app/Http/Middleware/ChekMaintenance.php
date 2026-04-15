<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ChekMaintenance
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan user sudah login dan memiliki role 'maintenance'
        if (Auth::check() && Auth::user()->role === 'maintenance') {
            return $next($request);
        }

        // Jika bukan maintenance, tendang ke halaman beranda atau login
        return redirect('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
    }
}
