<?php

namespace App\Http\Controllers;

use App\Exceptions\ApiService\ApiTokenExpired;
use App\Helpers\Helper;
use App\Http\Resources\ProductCollection;
use App\Models\Product;
use App\Models\RelationProducts;
use App\Services\ApiService;
use App\Services\DataForLeftSideShopPageService;
use App\Services\ProductService;
use App\Services\WishlistService;
use App\Services\CRM\SettingsService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Class ShopController
 * @package App\Http\Controllers
 */
class ShopController extends Controller
{
    /**
     * @var ProductService
     */
    private $productService;
    /**
     * @var DataForLeftSideShopPageService
     */
    private $dataForLeftSideShopPageService;
    /**
     * @var WishlistService
     */
    private $wishlistService;

    /**
     * @var ApiService
     */
    private $apiService;

    private $settingsService;

    /**
     * ShopController constructor.
     * @param ProductService $productService
     * @param DataForLeftSideShopPageService $dataForLeftSideShopPageService
     * @param WishlistService $wishlistService
     * @param ApiService $apiService
     */
    public function __construct(
        ProductService $productService,
        DataForLeftSideShopPageService $dataForLeftSideShopPageService,
        WishlistService $wishlistService,
        ApiService $apiService,
        SettingsService $settingsService
    ) {
        $this->productService = $productService;
        $this->dataForLeftSideShopPageService = $dataForLeftSideShopPageService;
        $this->wishlistService = $wishlistService;
        $this->apiService = $apiService;
        $this->settingsService = $settingsService;
    }

    /**
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     * @throws ApiTokenExpired
     */
    public function index()
    {
        return view('shop.index')->with([
            'boxInfo' => $this->productService->getIndexBoxInfo([28, 145]),
            'wishlistItems' => $this->productService->getWithlist(),
            'shopMessages' => $this->settingsService->getActiveMessages(),
        ]);
    }

    /**
     * @param $slug
     * @param Request $request
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function category(Request $request, $slug = null)
    {
        if (empty($slug)) {
            return redirect(route(locale() . '.shop-index'));
        }
        $slug = last($request->segments());
        /**
         * if slug is numeric
         */
        if (is_numeric($slug)) {
            $category = $this->dataForLeftSideShopPageService->getCategoryById($slug);

            if (empty($category->slug)) {
                return view('shop.category')->with([
                    'dataForLeftSide' => $this->dataForLeftSideShopPageService->collectData($slug)
                ]);
            }

            return redirect(route(locale() . '.shop-category', ['slug' => $category->slug]), 301);
        }

        return view('shop.category')->with([
            'dataForLeftSide' => $this->dataForLeftSideShopPageService->collectData($slug)
        ]);
    }


    /**
     * @param Request $request
     * @return ProductCollection
     * @throws ApiTokenExpired
     */
    public function ajaxCategoryProducts(Request $request)
    {
        $order = $request->post('order') ?? 'name';
        $dir = $request->post('dir') ?? 'asc';
        $filters = $request->has('filter') ? $request->post('filter') : false;

        return new ProductCollection($this->productService->getItemsFormCategory(
            $order, $dir, last($request->segments()), $filters
        ));
    }

    /**
     * @param $slug
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     * @throws ApiTokenExpired
     */
    public function product($slug = null)
    {
        $product = is_numeric($slug)
            ? Product::with('images')->findOrFail($slug)
            : Product::with('images')->where('slug', $slug)->firstOrFail();
        if (!empty($product->parent)) {
            $product = Product::findOrFail($product->parent);

            return redirect(route(locale() . '.shop-product', ['slug' => $product->slug]), 301);
        }

        /**
         * If product not found
         */
        if (!$product) {
            return redirect(route(locale() . '.shop-index'));
        }

        if(in_array($product->type, ['clothes', 'transfers']) && !(\App\Helpers\Helper::authUser() && (\App\Helpers\Helper::isSeller() || (isset(session('user')->customer_id) && in_array(session('user')->customer_id, ['487', '518', '119']))))) {
            return abort(404);
        }

        $relatedProducts = $this->getRelationProduct1($product->primary_id);
        $stockAmount = $this->fillInformationFromApi($product, $relatedProducts);

        $relatedProducts = $this->getRelationProduct($product->primary_id);

        $return = [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
            'isFavorite' => $product->isFavorite
        ];

        if (!is_numeric($slug) && $stockAmount) {
            $return['stockOnLager'] = $stockAmount;
        }

        return view('shop.product')->with($return);
    }

    /**
     * @param string $primary_id
     * @return array
     * @throws ApiTokenExpired
     */
    private function getRelationProduct(string $primary_id): array
    {
        $relationProduct = [];

        $relatedProductsWithUser = RelationProducts::where('product_id', $primary_id)
            ->where('relation_product_id', '!=', $primary_id)
            ->where('user_add', 1)
            ->orderBy('rate', 'desc')
            ->get()
            ->take(5);

        $relatedProductsWithoutUser = RelationProducts::where('product_id', $primary_id)
            ->where('user_add', 0)
            ->where('relation_product_id', '!=', $primary_id)
            ->orderBy('rate', 'desc')
            ->get();

        $ids = [];

        foreach ($relatedProductsWithUser as $relatedProduct) {
            if (in_array($relatedProduct->relation_product_id, $ids)) {
                continue;
            } else {
                $ids[] = $relatedProduct->relation_product_id;
                $relProduct = $this->productService->getAndFillProductByPrimaryId($relatedProduct->relation_product_id);
                $relProduct->isFavorite = $this->wishlistService->isFavorite($relatedProduct->relation_product_id);
                $relationProduct[] = $relProduct;
            }
        }

        $i = 0;
        foreach ($relatedProductsWithoutUser as $relatedProduct) {
            if (in_array($relatedProduct->relation_product_id, $ids)) {
               continue;
            } else {
                $i++;
                $ids[] = $relatedProduct->relation_product_id;
                $relProduct = $this->productService->getAndFillProductByPrimaryId($relatedProduct->relation_product_id);
                $relProduct->isFavorite = $this->wishlistService->isFavorite($relatedProduct->relation_product_id);
                $relationProduct[] = $relProduct;

                if($i === 3) {
                    break;
                }
            }
        }

        return $relationProduct;
    }

    private function getRelationProduct1(string $primary_id): Collection
    {
        $relatedProductsWithUser = RelationProducts::where('product_id', $primary_id)
            ->where('relation_product_id', '!=', $primary_id)
            ->where('user_add', 1)
            ->orderBy('rate', 'desc')
            ->get()
            ->take(5);

        $relatedProductsWithoutUser = RelationProducts::where('product_id', $primary_id)
            ->distinct('relation_product_id')
            ->where('user_add', 0)
            ->where('relation_product_id', '!=', $primary_id)
            ->orderBy('rate', 'desc')
            ->get()
            ->take(3);

        $mergedRelatedProducts = $relatedProductsWithUser->merge($relatedProductsWithoutUser);

        $ids = [];
        $countProductsWitoutUser = 0;
        foreach ($mergedRelatedProducts as $relatedProduct) {
            if (in_array($relatedProduct->relation_product_id, $ids)) {
                continue;
            }

            if ($relatedProduct->user_add === 0) {
                $countProductsWitoutUser++;
                if ($countProductsWitoutUser > 3) {
                    continue;
                }
            }

            $ids[] = $relatedProduct->relation_product_id;
        }

        return Product::with('images')->whereIn('primary_id', $ids)->get()->keyBy('primary_id');
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ApiTokenExpired
     */
    public function orderFromNotAuthUser(Request $request): JsonResponse
    {
        if(strlen($request->phone) < 10 ) {
            return response()->json('error');
        }
        [$type, $product_id] = explode('-', $request->product_id);
        $data = [
            'phone' => $request->phone,
            'product_type' => $type,
            'product_id' => $product_id,
            'product_vendor_code' => $request->article_number,
        ];

        $this->apiService->sendProductIdWithoutAuth($data);

        return response()->json('ok');
    }

    /**
     * @param $product
     *
     * @return mixed|null
     * @throws ApiTokenExpired
     */
    protected function getStockOnLager($product)
    {
        [$type, $id] = explode('-', $product->primary_id);

        if ($type !== 'p') {
            $stockOnLager = $this->apiService->getProductStock($product->primary_id);
        } else {
            $stockOnLager = null;
        }
        return $stockOnLager;
    }

    /**
     * @param Product    $product
     * @param Collection $relatedProducts
     *
     * @return int|null
     * @throws ApiTokenExpired
     */
    protected function fillInformationFromApi(Product $product, Collection $relatedProducts): ?int
    {
        $allProducts = (clone $relatedProducts)->put($product->primary_id, $product);
        $productInfo = $this->productService->getInfoForProductPageAndFillInfo($allProducts, $product->primary_id);
        if (empty($productInfo)) {
            return null;
        }

        $favoritesPrimaryIds = $this->wishlistService->getFavoriteByIds($allProducts->keys()->toArray());
        $product->isFavorite = \in_array($product->primary_id, $favoritesPrimaryIds);
        foreach ($relatedProducts as $item) {
            $item->isFavorite = \in_array($item->primary_id, $favoritesPrimaryIds);
        }

        return $productInfo->stockAmount ?? 0;
    }
}
