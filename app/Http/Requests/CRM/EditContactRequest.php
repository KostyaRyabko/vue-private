<?php

namespace App\Http\Requests\CRM;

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
            'company_id' => 'required',
            'primary_id' => 'required',
            'name' => 'required',
            'type' => '',
            'phone_number' => 'required',
            'email' => 'required|email:filter|unique:crm_contacts,email,' . $this->primary_id . ',primary_id'
        ];
    }
}
