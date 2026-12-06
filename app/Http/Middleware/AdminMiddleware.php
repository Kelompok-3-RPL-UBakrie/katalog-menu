<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Session::has('admin_logged_in') || Session::get('admin_role') !== 'admin') {
            return redirect()->route('admin.login')->withErrors([
                'login_error' => 'Akses ditolak! Silakan login sebagai Admin terlebih dahulu.'
            ]);
        }

        return $next($request);
    }
}