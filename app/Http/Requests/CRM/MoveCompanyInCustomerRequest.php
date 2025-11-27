<?php

namespace App\Http\Requests\CRM;

use Illuminate\Foundation\Http\FormRequest;

class MoveCompanyInCustomerRequest extends FormRequest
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
            'id' => 'required',
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'org_number' => 'required',
            'vat_number' => 'required',
            'utd_adress' => 'required',
            'postnr_utd_adress' => 'required',
            'postort_utd_adress' => 'required',
            'fakturamail' => 'required',
            'contact.*.name' => 'required',
            'contact.*.phone_number' => 'required',
            'contact.*.email' => 'required|unique:crm_contacts,email,*,id,deleted_at,NULL',
        ];
    }
}
