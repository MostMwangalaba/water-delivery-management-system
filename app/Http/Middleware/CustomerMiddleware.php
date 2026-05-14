<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }
        
        if (Auth::user()->role !== 'customer') {
            abort(403, 'Access Denied - Customer Only');
        }
        
        return $next($request);
    }
}
