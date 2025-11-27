<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use App\Services\WishlistService;

class QRController extends Controller
{
    private $productService;


    /**
     * ShopController constructor.
     * @param ProductService $productService
     * @param WishlistService $wishlistService
     */
    public function __construct(
        ProductService $productService
    )
    {
        $this->productService = $productService;
    }

    /**
     * @param false $code
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     * @throws \App\Exceptions\ApiService\ApiTokenExpired
     */
    public function show($code = false)
    {
        if (!$code) {
            return $this->redirectToIndex();
        }

        $primary_id = $this->convertQRCode($code);
        $product = $this->productService->getAndFillProductByPrimaryId($primary_id);

        if (!$product) {
            return $this->redirectToIndex();
        }
        return redirect(route(locale() . '.shop-product', ['slug' => $product->slug ?? $product->id]));
    }

    /**
     * Convert qr-code to primary_id
     * @param $code
     * @return false|string|string[]
     */
    public function convertQRCode($code)
    {
        $strCode = false;
        if (stripos($code, 'ct-') !== false) {
            $strCode = str_replace('ct-', 't-', $code);
        }
        if (stripos($code, 'cl-') !== false) {
            $strCode = str_replace('cl-', 'l-', $code);
        }
        if (stripos($code, 'cm-') !== false) {
            $strCode = str_replace('cm-', 'm-', $code);
        }
        if ($strCode != false) {
            $strCodeArr = explode('-', $strCode);
            $strCodeArr[1] = intval($strCodeArr[1])/123;
            $qrMap = [
                '1954'=>2733,
                '2246'=>2732,
                '2732'=>2246,
            ];
            if(isset($qrMap[$strCodeArr[1]])) {
                $strCodeArr[1] = $qrMap[$strCodeArr[1]];
            }
            $strCode = implode('-', $strCodeArr);
        }
        return $strCode;
    }

    /**
     * Redirect to index page
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function redirectToIndex()
    {
        return redirect(route(locale() . '.shop-index'));
    }
}
