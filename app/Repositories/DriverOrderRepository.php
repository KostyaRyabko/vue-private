<?php

namespace App\Repositories;

use App\Services\ApiService;
use App\Services\DTO\DriverOrder\DriverOrderDTO;
use Illuminate\Support\Collection;

class DriverOrderRepository
{
    /** @var ApiService */
    private $apiService;

    public function __construct(
        ApiService $apiService
    )
    {
        $this->apiService = $apiService;
    }

    public function getNotAssignedOrders(): Collection
    {
        $orders = $this->apiService->getReadyForDriverOrders()->filter(function (DriverOrderDTO $order) {
            return !$order->getDriverAssignId();
        });

        return $this->sortOrdersById($orders);
    }

    /**
     * @param Collection $orders
     * @return Collection
     */
    private function sortOrdersById(Collection $orders): Collection
    {
        return $orders->sortBy(function($item) { return $item->getId(); });
    }
}
