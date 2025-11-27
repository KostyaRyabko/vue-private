<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SellerStatisticResource extends JsonResource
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
            'name' => $this->name,
            'price' => ceil($this->price),
            'kostnad' => ceil($this->kostnad),
            'tb' => ceil($this->tb),
            'tg' => ceil($this->tg),
            'toolPrice' => ceil($this->tool_price),
            'toolKonstnad' => (float) $this->tool_kostnad,
            'toolTB' => (float) $this->tool_tb,
            'toolTG' => ceil($this->tool_tg),
            'materialPrice' => ceil($this->material_price),
            'materialKonstnad' => (float) $this->material_kostnad,
            'materialTB' => (float) $this->material_tb,
            'materialTG' => ceil($this->material_tg),
            'objectCount' => (float) $this->object_count,
            'customers' => (float) $this->customers,
            'activeCustomers' => (float) $this->activeCustomers,
            'orders' => (float) $this->orders,
            'deliveredOrders' => (float) $this->delivered_orders,
            'startDate' => $this->startWeek ? $this->startWeek->format('Y-m-d') : null,
            'endDate' => $this->endWeek ? $this->endWeek->format('Y-m-d') : null,
            'color' => $this->color
        ];
    }
}
