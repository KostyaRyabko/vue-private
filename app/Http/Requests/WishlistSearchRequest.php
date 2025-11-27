<?php

namespace App\Http\Requests;

use App\Helpers\Helper;
use Illuminate\Foundation\Http\FormRequest;

//TODO: Delete
class WishlistSearchRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        if (
            !Helper::isSeller()
            && (
                $this->has('all')
                || $this->has('company_id')
                || $this->has('contact_primary_id')
            )
        ) {
            return false;
        }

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
            'all' => 'nullable|bool',
            'company_id' => 'nullable|int',
            'contact_primary_id' => 'nullable|int',
        ];
    }
}
