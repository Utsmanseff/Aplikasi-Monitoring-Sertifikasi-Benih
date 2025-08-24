<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class EnsureIsAuthorized
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = Auth::user();

        // Periksa apakah user login dan memiliki salah satu role yang diizinkan
        if ($user && $user->role && in_array($user->role, $roles)) {
            return $next($request);
        }

        Session::flash('error', 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        return redirect()->back();
    }
}
