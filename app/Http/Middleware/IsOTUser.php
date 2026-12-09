<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class IsOTUser
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->otuser === 1) {
            return $next($request);
        }

        abort(403, "You don't have access to this page.");
    }
}
