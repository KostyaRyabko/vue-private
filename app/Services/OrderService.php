<?php

namespace App\Services;

use Illuminate\Http\Request;

class OrderService
{
    /**
     * @var ApiService
     */
    private $apiService;

    /**
     * OrderService constructor.
     * @param ApiService $apiService
     */
    public function __construct(ApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \App\Exceptions\ApiService\ApiTokenExpired
     */
    public function getList(Request $request)
    {
        return $this->apiService->getOrderList(
            session('token'),
            null,
            $request->get('date_from', '') ?? '',
            $request->get('date_to', '') ?? '',
            $request->get('status', '') ?? ''
        );
    }

    /**
     * @param $id
     * @return mixed
     */
    public function getInfo($id)
    {
        return $this->apiService->getOrderInfo(session('token'), $id);
    }

    /**
     * @param $id
     */
    public function cancel($id)
    {
        $this->apiService->cancelOrder(session('token'), $id);
    }
}
