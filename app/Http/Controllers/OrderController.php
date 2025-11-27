<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * @var OrderService
     */
    private $orderService;
    /**
     * @var ApiService
     */
    private $apiService;

    /**
     * OrderController constructor.
     * @param OrderService $orderService
     */
    public function __construct(OrderService $orderService, ApiService $apiService)
    {
        $this->orderService = $orderService;
        $this->apiService = $apiService;
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     * @throws \App\Exceptions\ApiService\ApiTokenExpired
     */
    public function list(Request $request)
    {
        return view('order.list')->with(['orders' => $this->orderService->getList($request)]);
    }

    /**
     * @param $id
     * @param Request $request
     * @return array|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function info($id, Request $request)
    {
        return $request->has('ajax')
            ? ['orderInfo' => $this->orderService->getInfo($id)]
            : view('order.info')->with([
                'id' => $id,
                'user' => $this->apiService->getUserInfo(session('token')),
                'orderInfo' => $this->orderService->getInfo($id)
            ]);
    }

    /**
     * @param $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function cancel($id)
    {
        $this->orderService->cancel($id);
        return redirect(route(locale() . '.order.list'))->with('success', 'message.success.order_cancel');
    }
}
