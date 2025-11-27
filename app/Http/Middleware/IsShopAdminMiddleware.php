<?php
declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use \App\Helpers\Helper;

/**
 * IsShopAdminMiddleware
 */
class IsShopAdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Helper::isShopAdmin()) {
            if ($request->expectsJson()) {
                throw new AuthenticationException();
            }

            return redirect('login');
        }

        return $next($request);
    }
}
