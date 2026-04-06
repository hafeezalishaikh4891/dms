<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckUserStatus
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user() && !$request->user()->is_active) {
            auth()->logout();
            return redirect('/login')->with('error', 'Your account has been disabled. Please contact an administrator.');
        }

        return $next($request);
    }
}
