<?php

namespace App\Http\Requests;

use App\Helpers\Helper;
use Illuminate\Foundation\Http\FormRequest;

class UpdateObjectRequest extends FormRequest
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
        $rules = [
            'object_id' => ['required'],
            'secondary_contact_add' => 'array',
            'secondary_contact_remove' => 'array',
        ];

        if (Helper::isShopAdmin()) {
            $rules = array_merge_recursive($rules, [
                'customer_contact_id' => ['required'],
                'name' => ['required'],
                'address' => ['required'],
                'postnummer' => ['required'],
                'ort' => ['required']
            ]);
        }

        return $rules;
    }
}
