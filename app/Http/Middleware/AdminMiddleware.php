<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if ($request->session()->has('id_tmu')) {
            // Pengguna sudah terotentikasi, lanjutkan ke rute berikutnya
            return $next($request);
        }

        $user = $request->user();

        if (!$user || !in_array($user->role_tmu, $roles)) {
            return redirect('/');
        }
        

        return $next($request);
    }
}