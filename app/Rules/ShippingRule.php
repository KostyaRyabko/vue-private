<?php

namespace App\Rules;

use App\Services\ApiService;
use Carbon\Carbon;
use Illuminate\Contracts\Validation\Rule;

/**
 * Class ShippingRule
 * @package App\Rules
 */
class ShippingRule implements Rule
{
    private $deliveryDate;
    private $shippingTime;
    /**
     * @var ApiService
     */
    private $apiService;
    /**
     * @var mixed
     */
    private $holidays;
    /**
     * @var mixed
     */
    private $shippingList;

    private $now;

    /**
     * ShippingRule constructor.
     * @param string $deliveryDate
     * @param string|null $shippingTime
     * @throws \App\Exceptions\ApiService\ApiTokenExpired
     */
    public function __construct(string $deliveryDate, string $type = ApiService::SHIPPING_LEV, ?string $shippingTime = null)
    {
        $this->now = now();
        $this->deliveryDate = Carbon::parse($deliveryDate);
        $this->shippingTime = $shippingTime;
        $this->apiService = resolve(ApiService::class);
        $this->holidays = collect($this->apiService->getHolidays());
        $this->shippingList = collect($this->apiService->getOrderShipping(session('token'), $type));
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        if ($this->isWeekendOrHoliday($this->deliveryDate)) {
            return false;
        }

        $shipping = $this->shippingList->where('id', $value)->first();

        if (preg_match('/^(RETTID)|(LEVTID)/', $shipping->thekod)) {
            return !empty($this->shippingTime);
        }
        if ($this->isFirstWorkingDay()) {
            return $this->shippingFirstWorkingDay($shipping->thekod);
        }

        if ($this->deliveryDate->isToday()) {
            return $this->isToDay($shipping->thekod);
        } elseif ($this->deliveryDate->isTomorrow()) {
            return $this->isTomorrow($shipping->thekod);
        } else {
            return $this->nextDay($shipping->thekod);
        }
    }

    /**
     * @param string $kod
     * @return bool
     */
    private function nextDay(string $kod): bool
    {
        if (preg_match('/^(LEVFRI)|(RETFRI)|(LEVTMWM)|(LEVSTOCK)|(RETTID)|(LEVTID)|(LEVANL)|(LEVBYTE)|(RETANL)|(LEVSMART)|(RETSMART)/', $kod)) {
            return true;
        }
        return false;
    }
    /**
     * @param string $kod
     * @return bool
     */
    private function shippingFirstWorkingDay(string $kod): bool
    {
        if (preg_match('/^(LEVDIR)|(RETDIR)|(LEVEXP)|(LEVANL)|(LEVBYTE)|(RETANL)|(LEVSTOCK)/', $kod)) {
            return true;
        }
        return false;
    }

    /**
     * @param string $kod
     * @return bool
     */
    private function isToDay(string $kod): bool
    {
        if (preg_match('/^(LEVDIR)|(RETDIR)|(LEVSMART)|(RETSMART)/', $kod)) {
            return $this->now->format('H') < 10;
        } elseif (preg_match('/^(LEVEXP)|(RETEXP)|(LEVANL)|(LEVBYTE)|(RETANL)/', $kod)) {
            return $this->now->format('H') < 14;
        } elseif (preg_match('/^LEVSTOCK/', $kod)) {
            return $this->now->format('H') < 16;
        }
        return false;
    }

    /**
     * @param string $kod
     * @return bool
     */
    private function isTomorrow(string $kod): bool
    {
        if (preg_match('/^(LEVFRI)|(LEVTMWM)|(RETFRI)|(RETTID)|(LEVTID)|(LEVSMART)|(RETSMART)/', $kod)) {
            return $this->now->format('H') < 16;
        } elseif (preg_match('/^(LEVDIR)|(LEVEXP)|(RETDIR)|(RETEXP)/', $kod)) {
            return $this->now->format('H') >= 16;
        } elseif (preg_match('/^(LEVSTOCK)|(LEVANL)|(LEVBYTE)|(RETANL)/', $kod)) {
            return true;
        }
        return false;
    }

    /**
     * @param Carbon $date
     * @return bool
     */
    private function isWeekendOrHoliday(Carbon $date): bool
    {
        return $date->isWeekend() || $this->holidays->search(
            function ($day) use ($date) {
                return $day == $date->format('Y-m-d');
            }
        );
    }
    private function isFirstWorkingDay()
    {
        if (!$this->isWeekendOrHoliday($this->now) && $this->now->format('H') < 16) {
            return false;
        }

        for ($i = 1; $i < 10; $i++) {
            $countDay = $this->now->clone()->addDays($i);
            if ($countDay->isSameDay($this->deliveryDate)) {
                break;
            }
            if (!$this->isWeekendOrHoliday($countDay)) {
                return false;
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
