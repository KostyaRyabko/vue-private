<?php

namespace App\Http\Requests;

use App\Rules\DeliveryDateRule;
use App\Rules\ShippingRule;
use App\Services\ApiService;
use App\Services\DTO\CreateOrderDTO;
use Illuminate\Foundation\Http\FormRequest;

class CreateOrderRequest extends FormRequest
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
            'delivery_date' => ['required', 'date_format:"Y-m-d"', new DeliveryDateRule()],
            'object_id' => ['required'],
            'contact_id' => ['required'],
            'shipping_id' => ['required', new ShippingRule($this->delivery_date ?? '', ApiService::SHIPPING_LEV, $this->shipping_time)],
            'address' => ['required'],
            'zip' => ['required'],
            'city' => ['required'],
            'contact_name' => ['required'],
            'contact_email' => ['required', 'email:filter'],
            'contact_phone' => ['required'],
            'special_prices'=>[]
        ];
    }

    public function dto(): CreateOrderDTO
    {
        return new CreateOrderDTO($this);
    }
}
