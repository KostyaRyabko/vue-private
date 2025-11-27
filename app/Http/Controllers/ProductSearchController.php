<?php

namespace App\Http\Controllers;

use App\Exceptions\ApiService\ApiTokenExpired;
use App\Http\Resources\ProductCollection;
use App\Models\Category;
use App\Models\Parameter;
use App\Models\Product;
use App\Models\Search;
use App\Models\ProductCategoryParameter;
use App\Services\ProductService;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use App\Services\DataForLeftSideShopPageService;
use Illuminate\Http\Resources\Json\ResourceCollection;

/**
 * Class ProductSearchController
 * @package App\Http\Controllers
 */
class ProductSearchController extends Controller
{
    /**
     * @var DataForLeftSideShopPageService
     */
    private $dataForLeftSideShopPageService;

    /**
     * @var ProductService
     */
    public $productService;

    /**
     * ProductSearchController constructor.
     * @param ProductService $productService
     * @param DataForLeftSideShopPageService $dataForLeftSideShopPageService
     */
    public function __construct(
        ProductService $productService,
        DataForLeftSideShopPageService $dataForLeftSideShopPageService
    ) {
        $this->productService = $productService;
        $this->dataForLeftSideShopPageService = $dataForLeftSideShopPageService;
    }

    /**
     * search products on site
     * @param Request $request
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\RedirectResponse
     */
    public function search(Request $request)
    {

        $search = $request->search ?? null;
        $order  = $request->order ?? null;
        $dir    = $request->dir ?? null;
        $filterCategories = $request->fc ?? null;
        $request->flash();

        /**
         * if empty search string return back page
         */
        if (empty($search)) {
            return redirect()->back();
        }

        /**
         * Collection products
         */
        $inventoryItems = $this->productService->getProductsBySearch($search, $filterCategories, $order, $dir);
        $inventoryItemsWithoutFilterCategories = $this->productService
            ->getProductsBySearch($search, null, $order, $dir);

        /**
         * Display one product
         */
        if ($inventoryItems instanceof Product) {
            return redirect(route(locale() . '.shop-product', ['slug' => $inventoryItems->slug ?? $inventoryItems->id]));
        }

        $selectedCategories = $filterCategories ?
            $this->productService->getSelectedCategories($filterCategories)
            : null;

        /**
         * Related categories
         */
        $relatedCategories = $this->productService->getRelatedCategories($inventoryItemsWithoutFilterCategories);

        if ($selectedCategories) {
            $relatedCategories = $relatedCategories->merge($selectedCategories);
        }

        $translated = translateCollection($relatedCategories);
        $sortedRelatedCategories = sortCollectionByName($translated);

        return view('shop.search')->with([
            'inventoryItems' => $inventoryItems,
            'relatedCategories' => $sortedRelatedCategories,
            'dataForLeftSide' => $this->dataForLeftSideShopPageService->productFilter($this->productService->idsProducts)
        ]);
    }

    /**
     * ajax search on site
     * @param Request $request
     * @return ProductCollection|array
     * @throws ApiTokenExpired
     */
    public function ajaxSearch(Request $request)
    {
        $searchString = $request->post('search');
        $products = $this->productService->searchProducts($searchString);
        $categories = $this->productService->searchCategories($searchString);

        $categoryService = resolve(CategoryService::class);

        return [
            'categories' => $categories->map(
                function (Category $cat) use ($categoryService) {
                    return [
                        'id' => $cat->id,
                        'slug' => $cat->slug,
                        'name' => $cat->name,
                        'image' => $categoryService->getCategoryImage($cat),
                        'url' => route(locale() . '.shop-category', $cat->getUriParameters())
                    ];
                }
            ),
            'products' => new ProductCollection($products)
        ];
    }

    /**
     * @param Request $request
     * @return ProductCollection
     * @throws ApiTokenExpired
     */
    public function filteredProducts(Request $request): ProductCollection
    {
        $order = $request->post('order') ?? 'name';
        $search = $request->post('search');
        $dir = $request->post('dir') ?? 'asc';
        $filterCategories = $request->has('fc') ? $request->post('fc') : [];
        $filters = $request->has('filter') ? $request->post('filter') : [];

        return new ProductCollection( $this->productService->getProductsBySearch(
            $search, array_column($filterCategories, 'param_value'), $order, $dir, $filters
        ));
    }
}
