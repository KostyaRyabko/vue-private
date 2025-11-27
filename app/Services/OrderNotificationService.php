<?php

namespace App\Services;

use App\Mail\OrderNotification;
use App\Mail\ReturnOrderNotification;
use App\Models\Product;
use App\Services\DTO\CreateOrderDTO;
use App\Services\DTO\OrderDTO;
use Bugsnag\BugsnagLaravel\Facades\Bugsnag;
use http\Exception\RuntimeException;
use App\Mail\MailSender\MailSender;

class OrderNotificationService
{
    public function orderNotification(array $ordersList, OrderDTO $orderDTO)
    {
        $cart = CartService::getCartInstance();
        $customer = session('user')->customer;
        $sendTo = [$orderDTO->getContactEmail() => $orderDTO->getContactName()];

        if ($orderDTO->getContactEmail() != $orderDTO->getDefaultContactEmail()  && $orderDTO->getDefaultContactEmail()) {
            $sendTo = array_merge($sendTo, [$orderDTO->getDefaultContactEmail() => $orderDTO->getDefaultContactName()]);
        }
        foreach ($ordersList as $orderItem) {
            $cartObject = [];

            foreach (CartService::getCartInstance()->content() as $element) {
                if ($orderItem->type == 'normal' && $element->options->type != Product::TRANSFERS_TYPE && $element->options->type != Product::CLOTHES_TYPE) {
                    $cartObject[] = $element;
                } else if ($orderItem->type == 'clothes' && $element->options->type == Product::CLOTHES_TYPE) {
                    $cartObject[] = $element;
                } else if ($orderItem->type == 'transfers' && $element->options->type == Product::TRANSFERS_TYPE) {
                    $cartObject[] = $element;
                }
            }

            $orderId = $orderItem->fake_id;
            $pdf = $this->generateOrderConfirmation('pdf.order-notification', $orderId, $orderDTO, $cart, $customer, (object)$cartObject);
            foreach ($sendTo as $email => $name) {
                try {
                    MailSender::send(new OrderNotification($orderId, $email, $name, $pdf));
                } catch (\Exception $ex) {
                    Bugsnag::notifyException($ex);
                }
            }
        }
    }

    public function returnOrderNotification(int $orderId, OrderDTO $orderDTO)
    {
        $customer = session('user')->customer;
        $cart = \Cart::instance('return_order');
        $sendTo = [$orderDTO->getContactEmail() => $orderDTO->getContactName()];

        if ($orderDTO->getContactEmail() != $orderDTO->getDefaultContactEmail() && $orderDTO->getDefaultContactEmail()) {
            $sendTo = array_merge($sendTo, [$orderDTO->getDefaultContactEmail() => $orderDTO->getDefaultContactName()]);
        }
        $pdf = $this->generateOrderConfirmation('pdf.return-order-notification', $orderId, $orderDTO, $cart, $customer);
        foreach ($sendTo as $email => $name) {
            try {
                MailSender::send(new ReturnOrderNotification($orderId, $email, $name, $pdf, $orderDTO->getObjectNumber()));
            } catch (\Exception $ex) {
                Bugsnag::notifyException($ex);
            }
        }
    }

    public function generateOrderConfirmation($view, $orderId, $orderDTO, $cart, $customer, $cartContent = [])
    {
        $countHyra = $sumHyra = $countMaterial = $sumMaterial = $totalCostPrice = $countTransfers = $sumTransfers = $countClothes = $sumClothes = 0;
        if ($orderDTO instanceof CreateOrderDTO) {
            [$countHyra, $sumHyra, $countMaterial, $sumMaterial, $totalCostPrice, $countTransfers, $sumTransfers, $countClothes, $sumClothes] = CheckoutService::sumAndCountProductsByType($cartContent);
        }
        $dtoItems = json_decode($orderDTO->getItems(), true);
        $convertedDto = [];

        foreach ($dtoItems ?? [] as $item) {
            if (isset($item['specialPrice'])) {
                $convertedDto[$item['id']] = $item['specialPrice'];
            }
        }

        return \PDF::loadView($view, [
            'orderId' => $orderId,
            'orderDTO' => $orderDTO,
            'cart' => (!empty($cartContent)) ? $cartContent : $cart->content(),
            'convertedDto' => $convertedDto,
            'totalPrice' => $cart->subtotalFloat(),
            'customer' => $customer,
            'countHyra' => $countHyra,
            'sumHyra' => $sumHyra,
            'countMaterial' => $countMaterial,
            'sumMaterial' => $sumMaterial,
            'countTransfers' => $countTransfers,
            'sumTransfers' => $sumTransfers,
            'countClothes' => $countClothes,
            'sumClothes' => $sumClothes
        ]);
    }
}
