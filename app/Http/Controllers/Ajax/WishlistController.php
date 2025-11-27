<?php

namespace App\Http\Controllers\Ajax;

use App\Helpers\Helper;
use App\Models\Wishlist;
use App\Models\WishlistCategory;
use App\Services\Lists\WishlistCompaniesService;
use App\Services\Lists\WishlistService as WishlistListService;
use App\Services\ProductService;
use App\Services\WishlistService;
use Illuminate\Http\Request;
use \Illuminate\Http\JsonResponse;
use App\Helpers\NumberHelper;
use Illuminate\Support\Facades\Validator;


class WishlistController
{
    /**
     * @var WishlistService
     */
    private $wishlistService;
    /**
     * @var ProductService
     */
    private $productService;

    /**
     * @var Wishlist
     */
    public $wishlistModel;

    /**
     * @var WishlistCategory
     */
    private $wishlistCategory;

    /**
     * @var WishlistListService
     */
    private $wishlistListService;

    /**
     * @var WishlistCompaniesService
     */
    private $wishlistCompaniesService;

    /**
     * WishlistController constructor.
     * @param WishlistService $wishlistService
     * @param ProductService $productService
     * @param Wishlist $wishlistModel
     * @param WishlistCategory $wishlistCategory
     * @param WishlistListService $wishlistListService
     * @param WishlistCompaniesService $wishlistCompaniesService
     */
    public function __construct(
        WishlistService          $wishlistService,
        ProductService           $productService,
        Wishlist                 $wishlistModel,
        WishlistCategory         $wishlistCategory,
        WishlistListService      $wishlistListService,
        WishlistCompaniesService $wishlistCompaniesService
    )
    {
        $this->wishlistService = $wishlistService;
        $this->productService = $productService;
        $this->wishlistModel = $wishlistModel;
        $this->wishlistCategory = $wishlistCategory;
        $this->wishlistListService = $wishlistListService;
        $this->wishlistCompaniesService = $wishlistCompaniesService;
    }

    /**
     * @param int $id
     * @param Request $request
     * @return JsonResponse
     * @throws \App\Exceptions\ApiService\ApiTokenExpired
     */
    public function products(int $id, Request $request): JsonResponse
    {
        if (Helper::isSeller()) {
            $wishlist = $this->wishlistCategory::whereUserType($this->wishlistModel::USER_TYPE_SELLER)->find($id);
        } else {
            $wishlist = $this->wishlistService->filterByUser()->find($id);
        }

        if (!$wishlist) {
            return response()->json([
                'success' => false,
            ]);
        }

        $productsList = $this->productService->findProductByWishListId($id, $request->all());
        $products = [];
        foreach ($productsList->items() as $product) {
            $productFormat = $product->toArray();
            $productFormat['price_format'] = NumberHelper::moneyFormat($productFormat['price']);
            $productFormat['price'] = $productFormat['price'];
            $productFormat['cost_price'] = NumberHelper::moneyFormat($productFormat['cost_price']);
            $productFormat['belstroj_price'] = NumberHelper::moneyFormat($productFormat['belstroj_price']);
            if ($product->show_only_user_price  && $product->belstroj_price !== null) {
                $productFormat['user_price_format'] = NumberHelper::moneyFormat($product->belstroj_price);
                $productFormat['user_price'] = $product->belstroj_price;
            } else {
                $productFormat['user_price_format'] = NumberHelper::moneyFormat($product->user_price);
                $productFormat['user_price'] = $product->user_price;
            }

            $products[] = $productFormat;
        }

        return response()->json([
            'success' => true,
            'products' => $products,
            'total' => $productsList->total(),
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function addProduct(Request $request): JsonResponse
    {
        if ($request->has('wishlist_category_id')) {
            $this->wishlistService->add(
                $request->post('product_primary_id'),
                $request->post('wishlist_category_id')
            );
        } else {
            return response()->json([
                'success' => false,
            ]);
        }

        return response()->json([
            'success' => true,
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function deleteProduct(Request $request): JsonResponse
    {
        Wishlist::whereProductPrimaryId($request->post('product_primary_id'))
            ->where('wishlist_id', $request->post('wishlist_category_id'))
            ->delete();

        return response()->json([
            'success' => true,
        ]);
    }

    public function addToCart(Request $request): JsonResponse
    {
        $validator = Validator::make($request->post(), [
            'id' => 'required',
            'products' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ]);
        }

        if (Helper::isSeller()) {
            $wishlist = $this->wishlistCategory::whereUserType($this->wishlistModel::USER_TYPE_SELLER)
                ->with('wishlists')
                ->find($request->post('id'));
        } else {
            $wishlist = $this->wishlistService->filterByUser()
                ->with('wishlists')
                ->find($request->post('id'));
        }

        $products = $request->post('products');
        if (!$wishlist || !$wishlist->getProductsCount() || !$products) {
            return response()->json([
                'success' => false,
            ]);
        }

        $cartItem = $this->wishlistService->addToCart($products);

        return response()->json([
            'success' => $cartItem,
        ]);
    }
}
