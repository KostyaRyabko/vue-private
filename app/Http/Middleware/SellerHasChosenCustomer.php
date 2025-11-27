<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SellerHasChosenCustomer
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
        if (session()->has('user') && session('user')->role == config('api-service.role.seller')
            && !session()->has('customer_id')) {
            return redirect(route(locale() . '.seller.customers'));
        }
        return $next($request);
    }
}
