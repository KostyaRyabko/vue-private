<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class EditContactRequest extends FormRequest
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
            'primary_id' => ['required'],
            'name' => ['required'],
            'email' => [
                'required',
                'email:filter',
                Rule::unique('crm_contacts')->ignore($this->request->get('primary_id'), 'primary_id')
            ],
            'phone_number' => ['required'],
            'type' => ['integer'],
            'has_account' => ['integer'],
            'is_shop_admin' => ['integer'],
        ];
    }
}
