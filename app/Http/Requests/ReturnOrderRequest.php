<?php

namespace App\Http\Requests;

use App\Rules\DeliveryDateRule;
use App\Rules\ShippingRule;
use App\Services\ApiService;
use App\Services\DTO\ReturnOrderDTO;
use Illuminate\Foundation\Http\FormRequest;

class ReturnOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'object_id' => ['required'],
            'contact_id' => ['required'],
            'delivery_date' => ['required', 'date', 'date_format:"Y-m-d"', 'after:yesterday', new DeliveryDateRule()],
            'shipping_id' => ['required', new ShippingRule($this->delivery_date ?? '', ApiService::SHIPPING_RET, $this->shipping_time)],
            'products' => ['required', 'array'],
            'address' => ['required'],
            'zip' => ['required'],
            'city' => ['required'],
            'contact_name' => ['required'],
            'contact_email' => ['required', 'email:filter'],
            'contact_phone' => ['required'],
        ];
    }

    public function dto(): ReturnOrderDTO
    {
        return new ReturnOrderDTO($this);
    }
}
