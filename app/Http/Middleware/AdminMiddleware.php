<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $adminPassword = $request->session()->get('admin_authenticated');
        
        if (!$adminPassword) {
            if ($request->is('admin/login') || $request->is('admin/auth')) {
                return $next($request);
            }
            return redirect()->route('admin.login');
        }
        
        return $next($request);
    }
}
