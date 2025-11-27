<?php

namespace App\Http\Middleware;

use App\Helpers\Helper;
use App\Services\CartService;
use Closure;
use Illuminate\Http\Request;

class IsEmptyCart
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
        if (!Helper::isSeller()) {
            if (CartService::getCartInstance()->countInstances() < 1) {
                return redirect(route(locale() . '.shop-index'));
            }
        }
        return $next($request);
    }
}
