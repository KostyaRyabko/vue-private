<?php

namespace App\Helpers;

class NumberHelper
{
    /**
     * @param $amount
     * @param int $decimals
     * @param string $dec_point
     * @return string|null
     */
    public static function moneyFormat($amount, int $decimals = 2, string $dec_point = ','): ?string
    {
        return number_format($amount, $decimals, $dec_point, ' ');
    }

    /**
     * @param float $number
     * @param int $decimals
     * @param string $dec_point
     * @return float
     */
    public static function roundNumber(float $number, int $decimals = 2, string $dec_point = '.'): float
    {
        return rtrim(rtrim(number_format($number, $decimals, $dec_point, ''), '0'), $dec_point);
    }
}
