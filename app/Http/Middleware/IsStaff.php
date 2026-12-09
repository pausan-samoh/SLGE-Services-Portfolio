<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

/** Allows admin / superadmin — blocks lecturer & students */
class IsStaff
{
    public function handle($request, Closure $next)
    {
        $user = Auth::guard('executive')->user();
        if ($user && in_array($user->role, ['admin', 'superadmin', 'staff'])) {
            return $next($request);
        }
        return redirect('/')->with('error', 'Access denied. Staff or above required.');
    }
}
