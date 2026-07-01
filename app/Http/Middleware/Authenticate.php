<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Authenticate
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            session()->put('url.intended', $request->url());
            return redirect('/login');
        }

        return $next($request);
    }
}
