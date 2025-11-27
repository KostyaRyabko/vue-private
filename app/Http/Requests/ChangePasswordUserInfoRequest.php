<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChangePasswordUserInfoRequest extends FormRequest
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

    public function messages(): array
    {
        return [
            'password.regex' => 'password_must_contain_uppercase_and_number',
            'password_confirmation.same' => 'passwords_must_match',
        ];
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'old_password' => ['required'],
            'password' => 'required|min:8|regex:/(?=.*\d)(?=.*[A-Z]).*/',
            'password_confirmation' => 'required|min:8|same:password',
        ];
    }
}
