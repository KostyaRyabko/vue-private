<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class MainSystemMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if ($request->header('bel-api') == 123456) {
            return $next($request);
        }
        abort(403);
    }
}
