<?php

namespace App\Http\Resources;

use App\Services\DTO\DriverOrder\DriverOrderDTO;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property DriverOrderDTO $resource
 */
class DriverOrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->resource->getId(),
            'shipping_id' => $this->resource->getShippingId(),
            'shipping_name' => $this->resource->getShippingName(),
            'shipping_code' => $this->resource->getShippingCode(),
            'priority' => $this->resource->getPriority(),
            'customer_id' => $this->resource->getCustomerId(),
            'customer_name' => $this->resource->getCustomerName(),
            'code' => $this->resource->getCode(),
            'city' => $this->resource->getCity(),
            'zip' => $this->resource->getZip(),
            'address' => $this->resource->getAddress(),
            'shipping_order' => $this->resource->getShippingOrder(),
            'object' => $this->resource->getObject(),
            'driver_assign_id' => $this->resource->getDriverAssignId(),
            'due_date' => $this->resource->getDueDate(),
            'volume' => $this->resource->getVolume(),
            'weight' => $this->resource->getWeight(),
            'is_full_volume' => $this->resource->getIsFullVolume(),
            'is_full_weight' => $this->resource->getIsFullWeight(),
            'collected' => $this->resource->getStatusCollected(),
            'created_at' => $this->resource->getCreatedAt(),
            'shipping_time' => $this->resource->getShippingTime(),
            'note' => $this->resource->getNote(),
            'client_message' => $this->resource->getClientMessage(),
            'is_rest' => $this->resource->isRestOrder(),
        ];
    }
}
