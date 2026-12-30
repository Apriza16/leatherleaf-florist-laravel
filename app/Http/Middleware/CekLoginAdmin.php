<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CekLoginAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login')
                ->with('error', 'Hak akses privat: silakan login sebagai Admin terlebih dahulu.');
        }

        return $next($request);
    }
}