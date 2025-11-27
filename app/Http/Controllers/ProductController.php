<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private $productService;

    /**
     * ProductController constructor.
     * @param ProductService $productService
     */
    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * @param $primary_id
     * @param $order_id
     * @return \App\Http\Resources\ProductResource
     * @throws \App\Exceptions\ApiService\ApiTokenExpired
     */
    public function getResourceProduct($primary_id, $order_id = null)
    {
        return $this->productService->getResourceProduct($primary_id, $order_id);
    }
}
