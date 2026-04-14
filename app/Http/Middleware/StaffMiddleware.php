<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class StaffMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() ||
            (!auth()->user()->isStaff() && !auth()->user()->isAdmin())) {
            abort(403, 'Access Denied');
        }
        return $next($request);
    }
}