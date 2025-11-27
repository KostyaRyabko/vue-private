<?php
declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;

/**
 * IsSellerLogin
 */
class IsSellerLogin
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
        if (!isset(session('user')->role)) {
            if ($request->expectsJson()) {
                throw new AuthenticationException();
            }

            $this->setUrlForRedirect($request);
            return redirect('login');
        }

        if (session('user')->role !== config('api-service.role.seller')) {
            if ($request->expectsJson()) {
                dd(session()->all());
                throw new AuthenticationException();
            }

            $this->setUrlForRedirect($request);
            return redirect('login');
        }

        return $next($request);
    }

    private function setUrlForRedirect(Request $request)
    {
        if (preg_match('/(stats)/', $request->url())) {
            session(['link' => $request->url()]);
        }
    }
}
