<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class UserHasToken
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
        if (!session()->has('token')) {
            return redirect(route(locale() . '.auth-login'));
        }
        return $next($request);
    }
}
