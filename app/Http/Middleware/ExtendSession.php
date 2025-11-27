<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ExtendSession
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

        if ($request->cookie('remember_me')) {
            config(['session.lifetime' => 2628000]);
        }
        return $next($request);
    }
}
