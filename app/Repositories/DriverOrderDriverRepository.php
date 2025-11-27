<?php

namespace App\Repositories;

use App\Services\ApiService;
use App\Services\DTO\DriverOrder\DriverDTO;
use App\Services\DTO\DriverOrder\DriverOrderDTO;
use Illuminate\Support\Collection;

class DriverOrderDriverRepository
{
    /** @var ApiService */
    private $apiService;

    public function __construct(ApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    public function getDrivers($withRelatedOrders = false): Collection
    {
        $drivers = $this->apiService->getDrivers();

        if ($withRelatedOrders) {
            $allOrders = $this->apiService->getReadyForDriverOrders();

            $groupedOrders = $allOrders->groupBy(function (DriverOrderDTO $item) {
                return $item->getDriverAssignId();
            });

            $drivers->map(function (DriverDTO $driver) use ($groupedOrders) {
                if (isset($groupedOrders[$driver->getId()])) {
                    $driver->setOrders($groupedOrders[$driver->getId()]);
                }

                return $driver;
            });
        }

        return $drivers;
    }
}