<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Requests\AssignOrdersToDriverBulkRequest;
use App\Http\Resources\DriverOrderDriverResource;
use App\Http\Resources\DriverOrderResource;
use App\Repositories\DriverOrderDriverRepository;
use App\Repositories\DriverOrderRepository;
use App\Services\ApiService;
use App\Services\DTO\DriverOrder\AssignOrderToDriverDTO;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;

class DriverOrderController
{
    public function getReadyOrders(
        DriverOrderRepository $driverOrderRepository,
        DriverOrderDriverRepository $driverOrderDriverRepository
    ): JsonResource
    {
        return DriverOrderResource::collection($driverOrderRepository->getNotAssignedOrders())
            ->additional([
                'meta' => [
                    'drivers' => DriverOrderDriverResource::collection(
                        $driverOrderDriverRepository->getDrivers(false),
                    ),
                ],
            ]);
    }

    public function getDrivers(DriverOrderDriverRepository $driverRepository): JsonResource
    {
        return DriverOrderDriverResource::collection(
            $driverRepository->getDrivers(true)
        );
    }

    public function assignOrdersBulk(
        AssignOrdersToDriverBulkRequest $request,
        ApiService $apiService
    ): Response
    {
        $apiService->bulkAssignOrdersToDriver(
            AssignOrderToDriverDTO::createCollectionFromBulkRequest($request)
        );

        return response('', 200);
    }
}
