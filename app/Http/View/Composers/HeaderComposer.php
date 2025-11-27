<?php

namespace App\Http\View\Composers;

use App\Models\Customer;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HeaderComposer
{
    /**
     * @var Request
     */
    private $request;

    private $customers = [];
    private $customerId = null;

    public function __construct(Request $request, Customer $customer)
    {
        $this->request = $request;

        $user = session('user');
        if ($user->role == config('api-service.role.seller')) {
            $this->customerId = session('customer_id');
            $this->customers = $customer->orderBy('name')->get();
        }
    }

    /**
     * @param View $view
     */
    public function compose(View $view): void
    {
        $view->with([
            'languages' => $this->getLanguagesLink(),
            'customerId' => $this->customerId,
            'customers' => $this->customers,
        ]);
    }

    /**
     * @return array
     */
    public function getLanguagesLink()
    {
        $languages = [];
        $segments = $this->request->segments();
        if (isset($segments[0]) && in_array($segments[0], config('locales.supported'))) {
            unset($segments[0], $segments[1]);
        }
        unset($segments[0]);

        $routeName = Route::currentRouteName();
        $routeName = Str::substr($routeName, 2, Str::length($routeName));

        foreach (config('locales.supported') as $prefix) {
            $languages[$prefix] = route($prefix . $routeName, $this->request->route()->parameters())
                . $this->getRequestParameters();
        }

        return $languages;
    }

    /**
     * @return string
     */
    public function getRequestParameters()
    {
        $position = strpos(url()->full(), '?');
        if ($position !== false) {
            return Str::substr(url()->full(), $position, Str::length(url()->full()));
        }
    }
}
