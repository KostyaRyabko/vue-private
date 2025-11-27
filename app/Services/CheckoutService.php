<?php

namespace App\Services;

use App\Exceptions\ApiService\{ApiTokenExpired, CreateOrderException};
use App\Helpers\Helper;
use App\Models\CRM\Contact;
use App\Services\CRM\ContactService;
use App\Http\Requests\{CreateOrderRequest, ReturnOrderRequest};
use App\Models\Product;
use Gloudemans\Shoppingcart\CartItem;

/**
 * Class CheckoutService
 * @package App\Services
 */
class CheckoutService
{
    /**
     * @var ApiService
     */

    private $apiService;

    /**
     * @var ContactService
     */
    private $contactService;
    /**
     * @var OrderNotificationService
     */
    private $orderNotificationService;

    public function __construct(ApiService $apiService, OrderNotificationService $orderNotificationService, ContactService $contactService)
    {
        $this->apiService = $apiService;
        $this->orderNotificationService = $orderNotificationService;
        $this->contactService = $contactService;
    }

    /**
     * @return array
     */
    public static function sumAndCountProductsByType($extraContent = []): array
    {
        $countHyra = 0;
        $sumHyra = 0;
        $countMaterial = 0;
        $sumMaterial = 0;
        $countClothes = 0;
        $sumClothes = 0;
        $countTransfers = 0;
        $sumTransfers = 0;
        $totalCostPrice = 0;
        $cartContent = CartService::getCartInstance()->content();
        if (!empty($extraContent)) {
            $cartContent = $extraContent;
        }
        foreach ($cartContent as $element) {
            if(Helper::showOnlyUserPrice()) {
                if ($element->options->belstroj_price !== null) {
                    $element->price = $element->options->belstroj_price;
                }
            }
            $totalCostPrice += $element->subtotal;
//            $totalCostPrice += ($element->options->cost_price ?? 0) * $element->qty;

            if ($element->options->type == Product::TRANSFERS_TYPE) {
                $countTransfers++;
                $sumTransfers += floatval($element->total);
            } else if ($element->options->type == Product::CLOTHES_TYPE) {
                $countClothes++;
                $sumClothes += floatval($element->total);
            } else if ($element->options->type != Product::MATERIAL_TYPE) {
                $countHyra++;
                $sumHyra += floatval($element->total);
            } else {
                $countMaterial++;
                $sumMaterial += floatval($element->total);
            }
        }

        return [$countHyra, $sumHyra, $countMaterial, $sumMaterial, $totalCostPrice, $countTransfers, $sumTransfers, $countClothes, $sumClothes];
    }

    /**
     * @return mixed
     * @throws ApiTokenExpired
     */
    public function getObjects()
    {
        if (Helper::withoutClient()) {
            return [];
        }
        return $this->apiService->getCustomerObjects(session('token'));
    }

    /**
     * @return mixed
     * @throws ApiTokenExpired
     */
    public function getContacts()
    {
        if (Helper::withoutClient()) {
            return [];
        }
        return $this->contactService->getCustomersContacts();
    }

    /**
     * @param CreateOrderRequest $request
     * @return mixed
     * @throws CreateOrderException
     */
    public function createOrder(CreateOrderRequest $request)
    {
        $dto = $request->dto();
        $order = $this->apiService->createOrder(session('token'), $dto);
//        Contact::find()


        if (CartService::getCartInstance()->content()->count()) {
            $this->orderNotificationService->orderNotification($order, $dto);
        }

        CartService::getCartInstance()->destroy();
//        return $order[0]->order_id;
        return true;
    }

    /**
     * @param ReturnOrderRequest $request
     * @return mixed
     * @throws CreateOrderException
     */
    public function returnOrder(ReturnOrderRequest $request)
    {
        $dto = $request->dto();
        $order = $this->apiService->returnOrder(session('token'), $dto);
        $this->orderNotificationService->returnOrderNotification($order->order_id, $dto);
        \Cart::instance('return_order')->destroy();
        return $order->order_id;
    }

    /**
     * @param string $type
     * @return array|mixed
     * @throws ApiTokenExpired
     */
    public function getShippingList(string $type = ApiService::SHIPPING_LEV)
    {
        if (Helper::withoutClient()) {
            return [];
        }
        return $this->apiService->getOrderShipping(session('token'), $type);
    }

    /**
     * @return array
     * @throws ApiTokenExpired
     */
    public function getHolidays(): array
    {
        $result = [];
        $holidays = $this->apiService->getHolidays();
        foreach ($holidays as $holiday) {
            $data = explode('-', $holiday);
            if ((int)$data[0] >= (int)now()->format('Y')) {
                $result[] = $holiday;
            }
        }
        return $result;
    }
}
