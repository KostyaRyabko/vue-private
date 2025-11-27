<?php

namespace App\Http\Resources;

use App\Models\CRM\CrmTodo;
use App\Models\User;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property CrmTodo $resource
 */
class TodoExtendedResource extends JsonResource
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
            'author_task' => [
                'id' => $this->resource->author_task_id,
            ],
            'header' => $this->resource->header,
            'type' => [
                'id' => $this->resource->type_id,
            ],
            'task_date_start' => $this->resource->task_date_start,
            'task_date_end' => $this->resource->task_date_end,
            'repeat_to_date' => $this->resource->repeat_to_date,
            'repeated_every_day' => $this->resource->repeated_every_day,
            'repeated_every_month' => $this->resource->repeated_every_month,
            'repeated_every_week' => $this->resource->repeated_every_week,
            'repeated_every_year' => $this->resource->repeated_every_year,
            'description' => $this->resource->description,
            'sellers' => $this->resource->sellers,
            'is_private' => $this->resource->is_private,
            'company' => [
                'id' => $this->resource->company_id,
            ],
            'contact' => [
                'id' => $this->resource->contact_id,
                'company' => [
                    'id' => $this->resource->contact->company_id ?? null
                ],
            ]
        ];
    }
}
