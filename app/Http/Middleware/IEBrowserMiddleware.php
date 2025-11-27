<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IEBrowserMiddleware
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
        $agent = strtolower($_SERVER['HTTP_USER_AGENT'] ?? '');
        if (strpos($agent, 'msie') || strpos($agent, 'trident/7')) {
            return redirect(route(locale() . '.ie-browser'));
        }
        return $next($request);
    }
}
