<?php

namespace App\Http\Resources;

use App\Models\CRM\CrmTodo;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property CrmTodo $resource
 */
class TodoResource extends JsonResource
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
            'id' => $this->resource->id,
            'header' => $this->resource->header,
            'type' => [
                'id' => $this->resource->type->id,
                'name' => $this->resource->type->name,
            ],
            'task_date_start' => (new Carbon($this->resource->task_date_start))->format('Y-m-d H:i'),
        ];
    }
}
