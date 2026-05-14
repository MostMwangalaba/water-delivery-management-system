<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DriverMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }
        
        if (Auth::user()->role !== 'driver') {
            abort(403, 'Access Denied - Driver Only');
        }
        
        return $next($request);
    }
}
