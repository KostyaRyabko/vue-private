<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class HasProductIdToReturnOrderRule implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param string $attribute
     * @param mixed $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $checkedProducts = [];

        foreach ($value as $products) {
            foreach ($products as $productName => $product) {
                if (isset($product['id'])) {
                    $checkedProducts[] = $product;
                }
            }
        }

        if(!$checkedProducts) {
            session()->flash('error-message', __('customer.cart_checked_error'));
            return false;
        }

        if($checkedProducts) {
            foreach($checkedProducts as $item) {
                if(isset($item['old_amount']) && !isset($item['amount']))
                {
                    session()->flash('error-message', __('customer.cart_amount_error'));
                    return false;
                }
            }
        }
        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'The validation error message.';
    }
}
