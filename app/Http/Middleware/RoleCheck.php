<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response; // Tambahkan ini

class RoleCheck
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Gunakan Auth:: (dengan A kapital)
        if (Auth::check() && in_array(Auth::user()->role, $roles)) {
            return $next($request);
        }

        return redirect('/')->with('error', 'Anda tidak memiliki hak akses.');
    }
}