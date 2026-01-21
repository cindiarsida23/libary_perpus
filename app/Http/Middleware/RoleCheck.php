<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; // WAJIB ADA

class RoleCheck
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Cek apakah sudah login dan apakah rolenya sesuai
        if (Auth::check() && Auth::user()->role == $role) {
            return $next($request);
        }

        // Jika tidak sesuai, kembalikan ke login
        return redirect('/login')->with('error', 'Akses ditolak!');
    }
}