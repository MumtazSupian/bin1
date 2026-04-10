<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->session()->get('logged_in')) {
            return redirect('/login');
        }

        if ($request->session()->get('role') !== 'admin') {
            abort(403, 'Akses ditolak! Khusus admin.');
        }

        return $next($request);
    }
}
