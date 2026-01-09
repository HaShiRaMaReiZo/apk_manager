<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DeveloperMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $developerAuthenticated = $request->session()->get('developer_authenticated');
        
        if (!$developerAuthenticated) {
            if ($request->is('developer/login') || $request->is('developer/auth')) {
                return $next($request);
            }
            return redirect()->route('developer.login');
        }
        
        return $next($request);
    }
}
