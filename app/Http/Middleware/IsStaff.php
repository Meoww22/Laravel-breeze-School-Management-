<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsStaff
{
public function handle($request, Closure $next)
{
    if (auth()->check() && auth()->user()->role === 'staff') {
        return $next($request);
    }

    abort(403);
}

}
