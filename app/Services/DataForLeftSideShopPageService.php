<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Parameter;
use App\Models\Product;
use App\Models\ProductCategoryParameter;
use Illuminate\Http\Request;

class DataForLeftSideShopPageService
{
    /**
     * @var Category
     */
    private $category;

    private $leftNavbar = null;
    private $filterOptions = null;
    private $filterParams = null;
    private $filterData = [
        'category_id' => null,
        'input' => [],
        'list' => [],
        'number' => [],
        'slug' => []
    ];

    public function __construct(Category $category)
    {
        $this->category = $category;
    }

    /**
     * @return bool
     */
    public function hasFilterFields(): bool
    {
        return !empty($this->filterData['input'])
            || !empty($this->filterData['list'])
            || !empty($this->filterData['number']);
    }

    /**
     * @param $slug
     * @return $this
     */
    public function collectData($slug)
    {
        $this->collectLeftSidePage($slug);
        $this->collectFilterData($slug);
        return $this;
    }

    /**
     * @param array $productIds
     * @return $this
     */
    public function productFilter(array $productIds)
    {
        return $this->collectFilterDataSearch($productIds);
    }


    /**
     * find category by id
     * @param $id
     * @return Category|Category[]|\Illuminate\Database\Eloquent\Collection|\Illuminate\Database\Eloquent\Model
     */
    public function getCategoryById($id)
    {
        return $this->category->findOrFail($id);
    }

    /**
     * @param $slug
     */
    protected function collectLeftSidePage($slug)
    {
        if ($slug == Product::TOOL_TYPE || $slug == Product::MATERIAL_TYPE || $slug == Product::CLOTHES_TYPE || $slug == Product::TRANSFERS_TYPE) {
            if($slug == 'transfers' && !(\App\Helpers\Helper::authUser() && (\App\Helpers\Helper::isSeller() || (isset(session('user')->customer_id) && in_array(session('user')->customer_id, ['487', '518']))))) {
                return abort(404);
            }

            $categoryInCollection = $this->category->with(['children' => function ($query) {
                return $query->whereNull('parent_id');
            }])
                ->whereNull('parent_id')
                ->where('type', $slug)
                ->orderBy('name')
                ->get();
            $translated = translateRecursiveCollection($categoryInCollection);
            $sorted = sortCollectionByName($translated);
            $this->leftNavbar = $sorted->groupBy('type');
        } else {
            $category = is_numeric($slug) ?
                $this->category->findOrFail($slug) :
                $this->category->where('slug', $slug)->first();

            if (!$category) abort(404);

            if(in_array($category->type, ['clothes', 'transfers']) && !(\App\Helpers\Helper::authUser() && (\App\Helpers\Helper::isSeller() || (isset(session('user')->customer_id) && in_array(session('user')->customer_id, ['487', '518']))))) {
                return abort(404);
            }

            $categoryInCollection = $this->category->with(['children' => function ($query) use ($category) {
                return $query->where('parent_id', $category->id);
            }])->where('parent_id', $category->parent_id)
                ->where('type', $category->type)
                ->orderBy('name')
                ->get();

            $translated = translateRecursiveCollection($categoryInCollection);
            $sorted = sortCollectionByName($translated);
            $this->leftNavbar = $sorted->groupBy('type');
        }
    }

    /**
     * @param array $productIds
     * @return $this|array
     */
    public function collectFilterDataSearch(array $productIds)
    {
        if(empty($productIds)) {
            return [];
        }

        $this->filterOptions = ProductCategoryParameter::whereIn('product_id', $productIds)
            ->get()
            ->groupBy('parameter_id')
            ->sortKeys();

        $this->filterParams = Parameter::orderBy('name')->find($this->filterOptions->keys());

        $this->generateFilterData();

        return $this;
    }

    /**
     * @param $slug
     * @return $this
     */
    public function collectFilterData($slug)
    {
        $this->filterData['slug'] = $slug;

        if ($slug == Product::TOOL_TYPE || $slug == Product::MATERIAL_TYPE || $slug == Product::CLOTHES_TYPE || $slug == Product::TRANSFERS_TYPE) {
            $categories = Category::where('type', $slug)->get();
            if ($categories->isNotEmpty()) {
                $this->filterOptions = ProductCategoryParameter::whereIn('category_id', $categories->pluck('id'))
                    ->get()
                    ->groupBy('parameter_id')
                    ->sortKeys();
                $this->filterParams = Parameter::orderBy('type')->find($this->filterOptions->keys());
            }
        } else {
            $this->filterData['slug'] = $slug;
            $category = is_numeric($slug) ?
                Category::find($slug) :
                Category::where('slug', $slug)
                ->first();

            if (!$category) abort(404);
            $category->load(['childrenRecursive']);

            $ids = $category->childrenAndSelfIds();
            $this->filterOptions = ProductCategoryParameter::whereIn('category_id', $ids)
                ->get()
                ->groupBy('parameter_id')
                ->sortKeys();
            $this->filterParams = Parameter::orderBy('name')->find($this->filterOptions->keys());

        }
        $this->generateFilterData();
        return $this;
    }

    private function generateFilterData()
    {
        foreach ($this->filterOptions->sortBy('name') as $keyParameter => $option) {
            $parameter = $this->filterParams->find($keyParameter);
            if ($parameter->isTextType()) {
                $this->filterData['input'][] = [
                    'label' => $parameter->name,
                    'param_id' => $parameter->id,
                    'unit' => $parameter->unit
                ];
            } elseif ($parameter->isListType()) {
                $this->filterData['list'][] = [
                    'label' => $parameter->name,
                    'param_id' => $parameter->id,
                    'options' => $this->createListOptions($option),
                    'unit' => $parameter->unit
                ];
            } elseif ($parameter->isNumberType()) {
                $option = $option->sortBy('value');
                $min = $option->first()->value;
                $max = $option->last()->value;
                if (is_numeric($min) && is_numeric($max)) {
                    if ($min == $max) {
                        $min -= 1;
                        $max += 1;
                    }
                    $this->filterData['number'][] = [
                        'label' => $parameter->name,
                        'param_id' => $parameter->id,
                        'min' => $min,
                        'max' => $max,
                        'unit' => $parameter->unit
                    ];
                }
            }
        }
        usort($this->filterData['input'], [self::class, "sortByLabel"]);
        usort($this->filterData['list'], [self::class, "sortByLabel"]);
        usort($this->filterData['number'], [self::class, "sortByLabel"]);
    }

    private function sortByLabel($x, $y)
    {
        return strcasecmp($x['label'], $y['label']);
    }

    private function createListOptions($options)
    {
        $result = [];
        foreach ($options->groupBy('value')->sortKeys() as $key => $option) {
            $result[] = [
                'label' => $key,
                'count' => $option->count()
            ];
        }
        return $result;
    }

    /**
     * @return array
     */
    public function getFilterData(): array
    {
        return $this->filterData;
    }

    public function getLeftNavbar()
    {
        return $this->leftNavbar;
    }
}
