<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateObjectRequest extends FormRequest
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
            'address' => ['required'],
            'postnummer' => ['required'],
            'ort' => ['required'],
            'customer_contact_id' => ['required'],
            'second_contacts_id' => 'array',
            'second_contacts_id.*' => 'int',
        ];
    }
}
