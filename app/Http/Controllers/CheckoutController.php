<?php

namespace App\Http\Controllers;

use App\Exceptions\ApiService\{ApiTokenExpired, CreateOrderException};
use App\Models\CRM\Contact;
use Cart;
use App\Http\Requests\{CreateOrderRequest, ReturnOrderRequest};
use App\Services\{ApiService, CartService, CheckoutService};
use CurrentSeller;
use Illuminate\Contracts\View\{Factory, View};
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use stdClass;
use Illuminate\Http\Request;

/**
 * Class CheckoutController
 * @package App\Http\Controllers
 */
class CheckoutController extends Controller
{
    /**
     * @var CheckoutService
     */
    private $checkoutService;
    /**
     * @var CartService
     */
    private $cartService;

    /**
     * CheckoutController constructor.
     * @param CheckoutService $checkoutService
     * @param CartService $cartService
     */
    public function __construct(CheckoutService $checkoutService, CartService $cartService)
    {
        $this->checkoutService = $checkoutService;
        $this->cartService = $cartService;
    }

    /**
     * @return Factory|View
     * @throws ApiTokenExpired
     */
    public function index()
    {
        $this->cartService->syncProductPriceInCart();
        [$countHyra, $sumHyra, $countMaterial, $sumMaterial, $totalCostPrice, $countTransfers, $sumTransfers, $countClothes, $sumClothes] = $this->checkoutService::sumAndCountProductsByType();
        $currentUser = CurrentSeller::user();
        $isCurrentUserSeller = isset($currentUser->roles) ?  strripos($currentUser->roles,'seller') : 'not_seller';

        if (\App\Helpers\Helper::isBuyerUser()) {
            $contact = Contact::where('primary_id', '=', session('user')->id)->firstOrFail();
            session('user')->rest_budget = $contact->rest_budget;
        }

        return view('checkout.index')->with([
            'cart' => CartService::getCartInstance()->content(),
            'totalPrice' => CartService::getCartInstance()->subtotalFloat(),
            'totalCostPrice' => $totalCostPrice,
            'countHyra' => $countHyra,
            'sumHyra' => $sumHyra,
            'countMaterial' => $countMaterial,
            'sumMaterial' => $sumMaterial,
            'objects' => $this->checkoutService->getObjects(),
            'contacts' => $this->checkoutService->getContacts(),
            'shipping' => $this->translateShippingList($this->checkoutService->getShippingList()),
            'hasSpecialShipping' => $this->cartService->hasSpecialShipping(),
            'holidays' => $this->checkoutService->getHolidays(),
            'isCurrentUserSeller' => $isCurrentUserSeller
        ]);
    }

    /**
     * @param CreateOrderRequest $request
     * @return RedirectResponse|Redirector
     * @throws CreateOrderException
     */
    public function createOrder(CreateOrderRequest $request)
    {

        $order = $this->checkoutService->createOrder($request);
        return redirect(
            route(locale() . '.order.list'))
            ->with('success', 'message.success.new_order');
    }

    /**
     * @param ReturnOrderRequest $request
     * @return RedirectResponse|Redirector
     * @throws CreateOrderException
     */
    public function returnOrder(ReturnOrderRequest $request)
    {
        return redirect(route(locale() . '.order.info', $this->checkoutService->returnOrder($request)))
            ->with('success', 'message.success.new_return_order');
    }

    /**
     * @return Application|Factory|View|RedirectResponse|Redirector
     * @throws ApiTokenExpired
     */
    public function returnOrderShow()
    {
        $cardInfo = Cart::instance('return_order')->content();

        if ($cardInfo->isEmpty()) {
            return redirect('/');
        }
        $objects = $this->checkoutService->getObjects();
        $convertObjectToArray = json_decode(json_encode($objects), true);
        $selectedObjectIndex = array_search(
            $cardInfo->first()->options->object_id, array_column($convertObjectToArray, 'id')
        );
        $selected_object = $objects[$selectedObjectIndex] ?? new stdClass();
        unset($objects[$selectedObjectIndex]);
        return view('checkout.return', [
            'objects' => array_values($objects),
            'contacts' => $this->checkoutService->getContacts(),
            'cart' => $cardInfo,
            'dataObject' => $selected_object,
            'shipping' => $this->translateShippingList($this->checkoutService->getShippingList(ApiService::SHIPPING_RET)),
            'hasSpecialShipping' => $cardInfo->first()->options->hasSpecialShipping,
            'holidays' => $this->checkoutService->getHolidays()
        ]);
    }

    /**
     * @param $shipping
     * @return mixed
     */
    public function translateShippingList($shipping)
    {
        if ($shipping) {
            foreach ($shipping as &$item) {
                $item->name = __("shipping.{$item->id}");
            }
        }
        return $shipping;
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getCheckoutItems(Request $request)
    {
        if ($request->ajax()) {
            $cart = CartService::getCartInstance()->content();

            $productAttributes = [];
            foreach ($cart as $item) {
                $productAttributes[$item->rowId] = [
                    'link' => route(locale() . '.shop-product', $item->options->id),
                    'unit' => __('product.' . $item->options->unit),
                ];
            }

            return response()->json([
                'cart' => $cart,
                'productAttributes' => $productAttributes,
            ]);
        }

        return response()->json('Is not ajax query');
    }
}
