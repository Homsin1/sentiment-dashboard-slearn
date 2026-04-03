<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Jika user belum login atau role tidak sesuai, lempar ke dashboard
        if (!$request->user() || $request->user()->role !== $role) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak! Halaman ini hanya untuk Administrator.');
        }

        return $next($request);
    }
}