<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekSession
{
    public function handle(Request $request, Closure $next): Response
    {
        // Jika user BELUM login, tendang kembali ke halaman login
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Anda harus login terlebih dahulu!');
        }

        return $next($request);
    }
}