<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Helpers\ShippingColor;
use App\Http\Requests\AssignOrderToDriverRequest;
use App\Services\ApiService;
use App\Services\DTO\DriverOrder\AssignOrderToDriverDTO;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpKernel\Exception\HttpException;

class DriverOrderController
{
    public function index(ApiService $apiService)
    {
        $this->checkAccess();

        return view('driver-order.index', [
            'canAssign' => $this->canAssign(),
            'shippingColorMap' => ShippingColor::getShippingColorMap(),
        ]);
    }

    public function drivers(ApiService $apiService)
    {
        $this->checkAccess();

        return view('driver-order.drivers', [
            'data' => $apiService->getGroupedOrdersWithDrivers(),
            'canAssign' => $this->canAssign(),
            'shippingColorMap' => ShippingColor::getShippingColorMap(),
        ]);
    }

    private function checkAccess()
    {
        if (!Helper::isSuperAdmin() && !Helper::isAllowedRoles() && !Helper::isDriver()) {
            throw new HttpException(403);
        }
    }

    private function canAssign(): bool
    {
        return \App\Helpers\Helper::isSuperAdmin()
            || \App\Helpers\Helper::isWebShopRole([1, 3])
            || \App\Helpers\Helper::isDriver();
    }
}
