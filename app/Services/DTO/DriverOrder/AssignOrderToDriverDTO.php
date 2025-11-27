<?php

namespace App\Services\DTO\DriverOrder;

use App\Http\Requests\AssignOrdersToDriverBulkRequest;
use App\Http\Requests\AssignOrderToDriverRequest;
use Illuminate\Support\Collection;

class AssignOrderToDriverDTO
{
    /** @var int|string|null */
    private $driverId = null;

    /** @var int|string */
    private $orderId;

    /** @var int */
    private $shippingOrder = 0;

    /**
     * @return int|string|null
     */
    public function getDriverId()
    {
        return $this->driverId;
    }

    /**
     * @param int|string|null $driverId
     * @return $this
     */
    public function setDriverId($driverId): self
    {
        $this->driverId = $driverId;
        return $this;
    }

    /**
     * @return int|string
     */
    public function getOrderId()
    {
        return $this->orderId;
    }

    /**
     * @param int|string $orderId
     * @return $this
     */
    public function setOrderId($orderId): self
    {
        $this->orderId = $orderId;
        return $this;
    }

    public function getShippingOrder(): int
    {
        return $this->shippingOrder;
    }

    public function setShippingOrder(int $shippingOrder): self
    {
        $this->shippingOrder = $shippingOrder;
        return $this;
    }

    // Creators
    public static function createFromRequest(AssignOrderToDriverRequest $request): self
    {
        return (new self())
            ->setDriverId($request->get('driver_id'))
            ->setOrderId($request->get('order_id'))
            ->setShippingOrder($request->get('shipping_order') ?? 0);
    }

    public static function createCollectionFromBulkRequest(AssignOrdersToDriverBulkRequest  $request): Collection
    {
        $collection = collect();

        foreach ($request->get('orders') as $orderData) {
            $collection->push((new self())
                ->setDriverId($orderData['driver_id'] ?? null)
                ->setShippingOrder($orderData['shipping_order'] ?? 0)
                ->setOrderId($orderData['order_id'])
            );
        }

        return $collection;
    }
    
    /**
     * @return array
     */
    public function toArray()
    {
        return [
            'order_id' => $this->getOrderId(),
            'driver_id' => $this->getDriverId(),
            'shipping_order' => $this->getShippingOrder(),
        ];
    }
}
