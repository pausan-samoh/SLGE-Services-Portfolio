<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

/** Allows superadmin only */
class IsSuperAdmin
{
    public function handle($request, Closure $next)
    {
        $user = Auth::guard('executive')->user();
        if ($user && $user->role === 'superadmin') {
            return $next($request);
        }
        return redirect('/')->with('error', 'Access denied. Superadmin required.');
    }
}
