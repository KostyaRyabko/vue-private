<?php

namespace App\Http\Controllers\Ajax;

use App\Models\RelationProducts;
use App\Services\ApiService;
use App\Services\CRM\SettingsService;
use App\Services\CustomerService;
use App\Services\DataForLeftSideShopPageService;
use App\Services\ProductService;
use App\Services\ShopAttributesService;
use App\Services\WishlistService;
use Illuminate\Http\Request;

class ProductajaxController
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

    private $shopAttributesService;

    /**
     * @var CustomerService
     */
    private $customerService;

    /**
     * ShopController constructor.
     * @param ProductService $productService
     * @param DataForLeftSideShopPageService $dataForLeftSideShopPageService
     * @param WishlistService $wishlistService
     * @param ApiService $apiService
     */
    public function __construct(ProductService                 $productService,
                                DataForLeftSideShopPageService $dataForLeftSideShopPageService,
                                WishlistService                $wishlistService,
                                ApiService                     $apiService,
                                SettingsService                $settingsService,
                                ShopAttributesService          $shopAttributesService,
                                CustomerService                $customerService)
    {
        $this->productService = $productService;
        $this->dataForLeftSideShopPageService = $dataForLeftSideShopPageService;
        $this->wishlistService = $wishlistService;
        $this->apiService = $apiService;
        $this->settingsService = $settingsService;
        $this->shopAttributesService = $shopAttributesService;
        $this->customerService = $customerService;
    }


    public function getContactSizes($id)
    {
        return $this->shopAttributesService->getContactSizesGrid($id);
    }

    public function storeListSizes(Request $request)
    {
        return response()->json($this->shopAttributesService->setContactSizesGrid($request->id, $request->category));
    }

    /**
     * @param $slug
     * @throws ApiTokenExpired
     */
    public function product($slug = null)
    {
        /**
         * if slug is numeric
         * redirect to product page with 301 code response
         */


        return response()->json($this->shopAttributesService->getProductData($slug));
    }

    public function getVariationProduct(Request $request)
    {
        $attributes = $request->attributes_list;
        if (empty($attributes)) {
            return response()->json([
                'success' => false
            ]);
        }

        $data = $this->shopAttributesService->getProductByAttributes($attributes, $request->id);

        return response()->json([
            'success' => (!empty($data)) ? true : false,
            'variation' => $data
        ]);
    }

    public function storeSize(Request $request)
    {
        return response()->json([
            'status' => $this->shopAttributesService->saveContactSizes($request->id, $request->size, $request->sizeValue)
        ]);
    }


}
