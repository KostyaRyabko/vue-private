<?php

namespace App\Http\Resources;

use App\Services\DTO\DriverOrder\DriverDTO;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property DriverDTO $resource
 */
class DriverOrderDriverResource extends JsonResource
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
            'email' => $this->resource->getEmail(),
            'name' => $this->resource->getName(),
            'orders' => DriverOrderResource::collection($this->resource->getOrders()),
            'car_number' => $this->resource->getCarNumber(),
        ];
    }
}
