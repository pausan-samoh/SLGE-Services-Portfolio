<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as BaseVerifier;

class SkipCsrfForWebhook extends BaseVerifier
{
    protected $except = [
        '/webhook/line',
    ];

    public function handle($request, Closure $next)
    {
        return parent::handle($request, $next);
    }
}
