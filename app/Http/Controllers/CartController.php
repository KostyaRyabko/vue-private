<?php

namespace App\Http\Controllers;

use App\Http\Requests\CartAddReturnOrderRequest;
use App\Services\CartService;
use Illuminate\Http\Request;

/**
 * Class CartController
 * @package App\Http\Controllers
 */
class CartController extends Controller
{
    /**
     * @var CartService
     */
    private $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    /**
     * @param Request $request
     * @return array
     */
    public function addProduct(Request $request): array
    {
        $cartItems = [];
        if (isset($request->cart) && !empty($request->cart)) {
            foreach ($request->cart as $row) {
                $result = $this->cartService->addProduct($row);
                $cartItems[] = $result->rowId;
            }
        } else {
            $cartItem = $this->cartService->addProduct($request->post());
            $cartItems[] = $cartItem->rowId;
        }
        return [
            'status' => true,
            'row' => $cartItems,
            'countRows' => CartService::getCartInstance()->count()
        ];
    }
    /**
     * @param Request $request
     * @return array
     */
    public function addPackage(Request $request): array
    {
        $cartItem = $this->cartService->addPackage($request);
        return [
            'status' => true,
            'row' => '',
            'countRows' => CartService::getCartInstance()->count()
        ];
    }

    /**
     * @param Request $request
     * @return array
     */
    public function remove(Request $request): array
    {
        try {
            CartService::getCartInstance()->remove($request->post('rowId'));
        } catch (\Exception $exception) {
            //
        }
        return $this->cartService->getCartInfo();
    }

    /**
     * @param Request $request
     * @return array
     */
    public function changeAmount(Request $request): array
    {
        CartService::getCartInstance()->update($request->post('rowId'), $request->post('qty'));
        return $this->cartService->getCartInfo();
    }

    /**
     * @param Request $request
     * @return array
     */
    public function changeDiscount(Request $request): array
    {
        CartService::getCartInstance()->setDiscount($request->post('rowId'), (int)$request->post('discount'));
        return $this->cartService->getCartInfo();
    }

    /**
     * @param Request $request
     * @return array
     */
    public function changePrice(Request $request): array
    {
        CartService::getCartInstance()->update($request->post('rowId'), ['price' => (int)$request->post('new_list_price')]);
        return $this->cartService->getCartInfo();
    }

    /**
     * @param CartAddReturnOrderRequest $request
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function returnOrder(CartAddReturnOrderRequest $request)
    {
        $this->cartService->addReturnOrder($request);
        return redirect(route(locale() . '.checkout.return-order'));
    }

    /**
     * @return array
     */
    public function getCart(): array
    {
        return $this->cartService->getCartInfo();
    }

    public function emptyCart(): array
    {
        return $this->cartService->emptyCart();
    }

}
