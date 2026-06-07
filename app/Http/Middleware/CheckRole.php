<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Tolak jika belum login ATAU role tidak sesuai
        if (!Auth::check() || !in_array(Auth::user()->role_akses, $roles)) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki otorisasi untuk area ini.');
        }

        return $next($request);
    }
}