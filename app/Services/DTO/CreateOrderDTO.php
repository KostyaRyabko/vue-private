<?php

namespace App\Services\DTO;

use Gloudemans\Shoppingcart\CartItem;
use Illuminate\Http\Request;
use App\Services\CartService;

class CreateOrderDTO extends OrderDTO
{

    public $totalCheckoutPrice;
    public function __construct(Request $request)
    {
        parent::__construct($request);
        $this->items = $this->convertItems();
    }

    protected function convertItems($productData = [])
    {
        $finPrice = 0;

        try {
            $specialPrices = $this->getSpecialPrices() ? json_decode($this->getSpecialPrices(), true) : [];
        } catch (\Exception $ex) {
            $specialPrices = [];
        }

        $items = [];
        /** @var CartItem $cartItem */
        foreach (CartService::getCartInstance()->content() as $cartItem) {
            $item = [
                'id' => $cartItem->id,
                'amount' => $cartItem->qty
            ];

            if (isset($cartItem->options['contact_id']) && !empty($cartItem->options['contact_id'])) {
                $item['contact_id'] = $cartItem->options['contact_id'];
            }
            if (isset($cartItem->options['contact_name']) && !empty($cartItem->options['contact_name'])) {
                $item['contact_name'] = $cartItem->options['contact_name'];
            }
            if(isset($specialPrices[$cartItem->rowId])) {
                $item['specialPrice'] = $specialPrices[$cartItem->rowId];
            } else {
                $finPrice += $cartItem->price;
                $item['specialPrice'] = null;
            }
            $items[] = $item;
        }

        $this->totalCheckoutPrice = $finPrice;
        return json_encode($items);
    }
}
