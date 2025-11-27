<?php

namespace App\Http\View\Composers;

use App\Models\Category;
use App\Models\Customer;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NavBarComposer
{
    /**
     * @var Category
     */
    private $category;
    protected $level = 1;

    private $user;
    private $customers = [];
    private $customerId = null;

    public function __construct(Category $category, Customer $customer)
    {
        $this->category = $category;
        $this->user = session('user');
        if ($this->user->role == config('api-service.role.seller')) {
            $this->customerId = session('customer_id');
            $this->customers = $customer->orderBy('name')->get();
        }
    }

    /**
     * @param View $view
     */
    public function compose(View $view): void
    {
        $categories = $this->category
            ->with('parent')
            ->whereNull('parent_id')
            ->orderBy('name')
            ->get();

        $translated = translateRecursiveCollection($categories);
        $groupedCategories = $translated->groupBy('type');

        $view->with([
            'categories' => $groupedCategories,
            'user' => $this->user,
            'languages' => $this->getLanguagesLink(),
            'customerId' => $this->customerId,
            'customers' => $this->customers
        ]);
    }

    /**
     * @return array
     */
    public function getLanguagesLink()
    {
        $languages = [];
        $segments = request()->segments();
        if (isset($segments[0]) && in_array($segments[0], config('locales.supported'))) {
            unset($segments[0], $segments[1]);
        }
        unset($segments[0]);

        $routeName = Route::currentRouteName();
        $routeName = Str::substr($routeName, 2, Str::length($routeName));

        foreach (config('locales.supported') as $prefix) {
            $languages[$prefix] = route($prefix . $routeName, request()->route()->parameters())
                . $this->getRequestParameters();
        }

        return $languages; //$this->clearLanguages($languages, $segments);
    }

    /**
     * @param $languages
     * @param $segments
     * @return array
     */
    public function clearLanguages($languages, $segments)
    {
        if (in_array('checkout', $segments)) {
            $clearedLanguages = [];
            foreach ($languages as $key => $language) {
                $clearedLanguages[$key] = explode('?', $language)[0];
            }
            return $clearedLanguages;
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
