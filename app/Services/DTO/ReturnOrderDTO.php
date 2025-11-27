<?php

namespace App\Services\DTO;


use Illuminate\Http\Request;

class ReturnOrderDTO extends OrderDTO
{
    public function __construct(Request $request)
    {
        parent::__construct($request);
        $this->items = $this->convertItems($request->post('products'));
    }

    protected function convertItems($productData = [])
    {
        $items = [];
        foreach ($productData as $key => $products) {
            if ($key == 'tools') {
                foreach ($products as $product) {
                    $items[] = [
                        'id' => $product['id']
                    ];
                }
            } else {
                foreach ($products as $product) {
                    if (!empty($product['id'])) {
                        $items[] = [
                            'id' => $product['id'],
                            'amount' => $product['amount']
                        ];
                    }
                }
            }
        }
        return json_encode($items);
    }
}
