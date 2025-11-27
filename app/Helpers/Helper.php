<?php

namespace App\Helpers;

use App\Models\CRM\CrmCustomer;
use App\Services\ApiService;
use phpDocumentor\Reflection\Types\Integer;

/**
 * Class Helper
 * @package App\Helpers
 */
class Helper
{


    /**
     * @return ?string
     */
    public static function getUserFirstName(): ?string
    {

        if (session()->has('user') && isset(session('user')->name)) {
            $name = explode(' ', session('user')->name);
            return $name[0] ?? null;
        }
        return null;
    }

    /**
     * @return ?string
     */
    public static function getUserId(): ?string
    {

        if (session()->has('user') && isset(session('user')->id)) {
            $id = session('user')->id;
            return $id ?? null;
        }
        return null;
    }


    /**
     * @return bool
     */
    public static function authUser(): bool
    {
        return session()->has('user') && session('user')->role != config('api-service.role.anonymous');
    }

    /**
     * @return bool
     */
    public static function withoutClient(): bool
    {
        return session()->has('customer_id') && session('customer_id') == -1;
    }

    /**
     * @return bool
     */
    public static function isSeller(): bool
    {
        return self::authUser() && session('user')->role == config('api-service.role.seller');
    }

    /**
     * @return bool
     */
    public static function isBlocked(): bool
    {
        $customer = self::getCustomer();

        return $customer->is_blocked ?? false;
    }

    public static function getBlockedText(): string
    {
        $customer = self::getCustomer();
        if ($customer === null || !$customer->is_blocked) {
            return '';
        }

        return $customer->is_blocked_text ? $customer->is_blocked_text : __('customer.blocked');
    }

    /**
     * @return bool
     */
    public static function isShopAdmin(): bool
    {
        if (self::isSeller()) {
            return true;
        }
        return self::authUser() && isset(session('user')->is_shop_admin) && session('user')->is_shop_admin;
    }

    public static function isBuyerUser(): bool
    {
        return self::authUser() && isset(session('user')->account_type) && session('user')->account_type == 1;
    }

    public static function isSuperAdmin(): bool
    {
        return self::isSeller() && isset(session('user')->is_superadmin) && session('user')->is_superadmin;
    }

    public static function isAllowedRoles(): bool
    {
        $allowedRoles = [1,2,3]; // 1 - Admin; 2 - Account manager ; 3 - Inköp / produktansvarig
        return self::isSeller() && isset(session('user')->web_shop_role) && in_array(session('user')->web_shop_role, $allowedRoles);
    }

    public static function isDriver(): bool
    {
        return self::authUser() && isset(session('user')->is_driver) && session('user')->is_driver;
    }

    /**
     * @param array|int $role
     * @return bool
     */
    public static function isWebShopRole($role): bool
    {
        if (!is_array($role)) {
            $role = [$role];
        }

        return isset(session('user')->web_shop_role)
            && in_array(session('user')->web_shop_role, $role);
    }

    /**
     * @param $products
     * @throws \App\Exceptions\ApiService\ApiTokenExpired
     */
    public static function fillProductsDiscountAndStockInfo($products): void
    {
        if (Helper::authUser() && !Helper::withoutClient()) {
            $apiService = resolve(ApiService::class);
            $productInfo = $apiService->getInventoryItems(
                session('token'),
                implode(',', $products->pluck('primary_id')->toArray())
            );
            foreach ($productInfo as $price) {
                $product = $products->where('primary_id', $price->id)->first();
                if ($product) {
                    $product->setDiscount($price->discount ?? 0);
                    $product->setStock($price->stock ?? 0);
                }
            }
        }
    }

    /**
     * Check if there are any discounts for the user
     * @return bool
     */
    public static function showOnlyUserPrice(): bool
    {
        return in_array(session()->get('user')->customer_id ?? false, config('discount.without_discount'));
    }

    public static function forgetSessionVars(): void
    {
        session()->forget(['token', 'user', 'customer_id', 'company_id']);
    }

    public static function getCustomer(): ?CrmCustomer
    {
        if (self::authUser() && session('user') && session('user')->customer) {
            return CrmCustomer::where('primary_id', session('user')->customer->id)->first();
        }

        return null;
    }
}
