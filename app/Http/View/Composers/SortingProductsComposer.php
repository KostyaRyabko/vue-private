<?php

namespace App\Http\View\Composers;

use App\Helpers\Helper;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SortingProductsComposer
{
    /**
     * @var Request
     */
    private $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * @param View $view
     */
    public function compose(View $view): void
    {
        $view->with([
            'sortingElements' => $this->getSortingElements(),
            'sorting_label' => $this->getSortingLabel()
        ]);
    }

    private function getSortingElements()
    {
        $params = $this->request->all();
        $currentRouteName = \Route::currentRouteName();
        $elements = [];
        if (request()->id) {
            $params['id'] = request()->id;
        }
        $elements['sort_alphabetically_asc'] = route(
            $currentRouteName,
            array_merge($params, ['order' => 'name', 'dir' => 'asc'])
        );
        $elements['sort_alphabetically_desc'] = route(
            $currentRouteName,
            array_merge($params, ['order' => 'name', 'dir' => 'desc'])
        );

        if (Helper::authUser()) {
            $elements['lowest_price'] = route(
                $currentRouteName,
                array_merge($params, ['order' => 'price', 'dir' => 'asc'])
            );
            $elements['highest_price'] = route(
                $currentRouteName,
                array_merge($params, ['order' => 'price', 'dir' => 'desc'])
            );
        }

        return $elements;
    }

    private function getSortingLabel()
    {
        if ($this->request->has('order')) {
            if ($this->request->get('order') == 'price' && $this->request->get('dir') == 'desc') {
                return 'highest_price';
            } elseif ($this->request->get('order') == 'price' && $this->request->get('dir') == 'asc') {
                return 'lowest_price';
            } elseif ($this->request->get('order') == 'name' && $this->request->get('dir') == 'asc') {
                return 'sort_alphabetically_asc';
            } else {
                return 'sort_alphabetically_desc';
            }
        }
        return 'sort_alphabetically_asc';
    }
}
