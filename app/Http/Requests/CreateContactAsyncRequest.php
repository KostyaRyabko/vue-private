<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateContactAsyncRequest extends FormRequest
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
            'name' => ['required'],
            'email' => ['required', 'email:filter', 'unique:crm_contacts,email'],
            'phone_number' => ['required'],
            'type' => ['integer'],
            'has_account' => ['integer'],
            'is_shop_admin' => ['integer'],
        ];
    }
}
