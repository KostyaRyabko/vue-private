<?php

namespace App\Services;

use App\Exceptions\ApiService\ApiTokenExpired;
use App\Helpers\Helper;
use App\Models\Parameter;
use App\Models\Product;
use App\Models\ProductCategoryParameter;
use Cart;
use Gloudemans\Shoppingcart\CartItem;
use Illuminate\Http\Request;

/**
 * Class CartService
 * @package App\Services
 */
class CartService
{

    /**
     * @var ApiService
     */
    private $apiService;

    public function __construct(ApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    /**
     * @param array $cartItemData - array with required fields
     * [id, primary_id, name, qty, price]
     *
     * @return CartItem
     */
    public function addProduct(array $cartItemData)
    {
        $product = Product::wherePrimaryId($cartItemData['primary_id'] ?? 0)->firstOrFail();
        $hasSpecialShipping = $this->hasProductSpecialShipping($product);

        $cartItem = self::add(
            $cartItemData['primary_id'],
            $cartItemData['name'],
            $cartItemData['qty'] ?? 1,
            $cartItemData['price'],
            0,
            [
                'id' => $cartItemData['id'],
                'primary_id' => $cartItemData['primary_id'],
                'type' => $product->type,
                'belstroj_price' => $product->belstroj_price,
                'discount' => $cartItemData['discount'] ?? 0,
                'original_price' => (float)$cartItemData['price'],
                'article_number' => $cartItemData['article_number'] ?? '',
                'quantity_per_package' => $product->quantity_per_package,
                'sell_as' => $product->sell_as,
                'sell_as_locked' => $product->sell_as_locked,
                'unit' => $cartItemData['unit'] ?? '',
                'price_display' => $product->getPriceDisplay(),
                'price_display_tooltip' => $product->getPriceDisplay(true),
                'hasSpecialShipping' => $hasSpecialShipping,
                'cost_price' => $cartItemData['cost_price'] ?? 0,
                'contact_id' => $cartItemData['contact_id'] ?? 0,
                'contact_name' => $cartItemData['contact_name'] ?? 0,
            ]
        );
        $cartItem->associate(Product::class);
        $cartItem->setDiscountRate($cartItemData['discount'] ?? 0);

        return $cartItem;
    }

    /**
     * @param Request $request
     * @return CartItem
     */
    public function addPackage(Request $request): CartItem
    {
        $package = $request->post('package');
        $qty = $request->post('qty');

        foreach ($package as $item) {
            $product = Product::findOrFail($item['id']);
            $hasSpecialShipping = $this->hasProductSpecialShipping($product);
            $cartItem = self::add(
                $item['primary_id'],
                $item["name"],
                $item["amount"] * $qty,
                $item["price"],
                0,
                [
                    'id' => $item['id'],
                    'primary_id' => $item['primary_id'],
                    'type' => $product->type,
                    'discount' => $item['discount'] ?? 0,
                    'belstroj_price' => $product->belstroj_price,
                    'original_price' => (float)$item['price'],
                    'article_number' => $item['article_number'],
                    'quantity_per_package' => $product->quantity_per_package,
                    'sell_as' => $product->sell_as,
                    'sell_as_locked' => $product->sell_as_locked,
                    'unit' => $item['unit'],
                    'hasSpecialShipping' => $hasSpecialShipping,
                    'cost_price' => $product->cost_price
                ]
            );
            $cartItem->associate(Product::class);
            $cartItem->setDiscountRate($item['discount'] ?? 0);
        }

        return $cartItem;
    }

    /**
     * @throws ApiTokenExpired
     */
    public function syncProductPriceInCart(): void
    {
        if (!Helper::withoutClient()) {
            $cart = self::getCartInstance();
            $cartContent = $cart->content();
            $products = $this->apiService->getInventoryItems(
                session('token'),
                implode(',', $cartContent->pluck('id')->toArray())
            );

            foreach ($products ?? [] as $product) {
                $cartItem = $cartContent->first(function ($item) use ($product) {
                    if ($item->id == $product->id) {
                        return $item;
                    }
                });

                $productModel = Product::wherePrimaryId($cartItem->id)->first();
                if ($productModel) {
                    if ($cartItem->price == $cartItem->options->get('original_price')) {
                        $cart->update($cartItem->rowId, [
                            'price' => Product::wherePrimaryId($cartItem->id)->first()->price,
                            [
                                'options' => [
                                    'discount' => $product->discount ?? 0,
                                    'cost_price' => $product->cost_price ?? 0,
                                    'original_price' => Product::wherePrimaryId($cartItem->id)->first()->price,
                                ]
                            ]
                        ]);
                    }

                    if ($cartItem->discount == $cartItem->options->discount) {
                        $discount = Helper::showOnlyUserPrice() ? 0 : $product->discount ?? 0;
                        $cart->setDiscount($cartItem->rowId, $discount);
                    }
                } else {
                    $cart->remove($cartItem->rowId);
                }
            }
        }
    }

    /**
     * @return \Gloudemans\Shoppingcart\Cart
     */
    public static function getCartInstance()
    {
        if (!empty(session('user')->role) && session('user')->role === config('api-service.role.seller')) {
            return Cart::instance('cart_' . session('customer_id'));
        }

        return Cart::instance();
    }

    /**
     * @param $id
     * @param null $name
     * @param null $qty
     * @param null $price
     * @param int $weight
     * @param array $options
     * @return CartItem
     */
    public static function add($id, $name = null, $qty = null, $price = null, int $weight = 0, array $options = [])
    {
        return self::getCartInstance()->add($id, $name, $qty, $price, $weight, $options);
    }

    /**
     * @param $request
     */
    public function addReturnOrder($request)
    {
        Cart::instance('return_order')->destroy();
        $data = [];
        $data['object_id'] = $request->post('object_id');
        $data['hasSpecialShipping'] = false;
        $absentIds = [];
        foreach ($request->post('products') as $key => $products) {
            foreach ($products as $product) {
                if (!empty($product['id'])) {
                    $productModel = null;
                    if (!$data['hasSpecialShipping']) {
                        if ($key == 'tools') {
                            $productModel = Product::wherePrimaryId("t-{$product['tool_type_id']}")->first();
                        } elseif ($key == 'loan') {
                            $productModel = Product::wherePrimaryId($product['id'])->first();
                        }
                        if ($productModel) {
                            $data['hasSpecialShipping'] = $this->hasProductSpecialShipping($productModel);
                        } else {
                            $absentIds[] = $key == 'tools' ? "t-{$product['tool_type_id']}" : $product['id'];
                        }
                    }

                    $data['products'][$key][] = [
                        'id' => $product['id'],
                        'amount' => $product['amount'] ?? '',
                        'name' => $product['name'],
                        'code' => $product['code']
                    ];
                }
            }
        }
        if (!$data['hasSpecialShipping'] && count($absentIds)) {
            $data['hasSpecialShipping'] = $this->hasSpecialShippingInAbsentProduct($absentIds);
        }

        Cart::instance('return_order')->add('return_order', 'return order', 1, 0, 0, $data);
    }

    /**
     * @param array $ids
     * @return bool
     * @throws ApiTokenExpired
     */
    private function hasSpecialShippingInAbsentProduct(array $ids): bool
    {
        $parameters = collect($this->apiService->getProductParameters($ids));
        return $parameters->where('name', Parameter::SPECIAL_SHIPPING_KEY)
            ->where('value', Parameter::SPECIAL_SHIPPING_VALUE)
            ->count();
    }
    /**
     * @return array
     */
    public function getCartInfo(): array
    {
        $items = [];
        $cart = self::getCartInstance();

        foreach ($cart->content() as $cartItem) {
            $priceDisplay = $cartItem->options['price_display'] ?? null;
            if ($priceDisplay && \Lang::has($priceDisplay, locale())) {
                $priceDisplay = \Lang::get($priceDisplay, [], locale());
            }
            $priceDisplayTooltip = $cartItem->options['price_display_tooltip'] ?? null;
            if ($priceDisplayTooltip && \Lang::has($priceDisplayTooltip, locale())) {
                $priceDisplayTooltip = \Lang::get($priceDisplayTooltip, [], locale());
            }
            $items[] = [
                'is_tool' => $cartItem->options['type'] == 'tool',
                'rowId' => $cartItem->rowId,
                'name' => $cartItem->name,
                'product_url' => route(locale() . '.shop-product', $cartItem->options['id']),
                'qty' => $cartItem->qty,
                'price' => $cartItem->price,
                'quantity_per_package' => $cartItem->options['quantity_per_package'],
                'belstroj_price' => $cartItem->belstroj_price,
                'sell_as' => $cartItem->options['sell_as'],
                'sell_as_locked' => $cartItem->options['sell_as_locked'],
                'unit' => $cartItem->options['unit'],
                'price_display' => $priceDisplay,
                'price_display_tooltip' => $priceDisplayTooltip,
                'discount' => $cartItem->options['discount'],
                'type' => $cartItem->options['type'],
                'subtotal' => $cartItem->subtotal,
                'contact_id' => isset($cartItem->options['contact_id']) ? $cartItem->options['contact_id'] : 0,
                'contact_name' => isset($cartItem->options['contact_name']) ? $cartItem->options['contact_name'] : ''
            ];
        }
        return [
            'data' => $items,
            'total_price' => $cart->subtotalFloat(),
            'countRows' => CartService::getCartInstance()->count(),
            'hasSpecialShipping' => $this->hasSpecialShipping()
        ];
    }

    public static function getQuantityInfo(): int
    {
        $cart = self::getCartInstance();

        foreach ($cart->content() as $cartItem) {
            $items[] = [
                'rowId' => $cartItem->rowId,
            ];

        }

        if (isset($items)){
            $quantity = count($items);
        }else{
            $quantity = 0;
        }

        return $quantity;
    }

    public function emptyCart(): array
    {
        $cart = self::getCartInstance();
        $cart->destroy();
        return $this->getCartInfo();
    }

    /**
     * @param Product $product
     * @return bool
     */
    private function hasProductSpecialShipping(Product $product): bool
    {
        $param = \Cache::remember('special_shipping_parameter', 5, function () {
            return Parameter::where('name', 'like', Parameter::SPECIAL_SHIPPING_KEY)->first();
        });
        return $param && ProductCategoryParameter::where('parameter_id', $param->id)
            ->where('product_id', $product->id)
            ->where('value', 'like', Parameter::SPECIAL_SHIPPING_VALUE)
            ->exists();
    }

    /**
     * @return bool
     */
    public function hasSpecialShipping(): bool
    {
        $cart = CartService::getCartInstance()->content();
        return $cart->where('options.hasSpecialShipping', '=', true)->isNotEmpty();
    }
}
