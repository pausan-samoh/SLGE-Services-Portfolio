<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

/** Allows lecturer, admin, superadmin — blocks students */
class IsLecturer
{
    public function handle($request, Closure $next)
    {
        $user = Auth::guard('executive')->user();
        if ($user && in_array($user->role, ['lecturer', 'admin', 'superadmin', 'staff'])) {
            return $next($request);
        }
        return redirect('/')->with('error', 'Access denied. Lecturer or above required.');
    }
}
