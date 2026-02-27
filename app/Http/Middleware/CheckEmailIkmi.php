<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckEmailIkmi
{
    public function handle(Request $request, Closure $next): Response
    {
        // Memastikan user login dan emailnya berakhiran @ikmi.ac.id 
        if (auth()->check() && str_ends_with(auth()->user()->email, '@ikmi.ac.id')) {
            return $next($request);
        }

        // Jika tidak sesuai, akses ditolak (Forbidden) 
        abort(403, 'Akses Ditolak! Hanya akun @ikmi.ac.id yang boleh menghapus data.');
    }
}