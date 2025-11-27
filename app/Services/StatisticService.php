<?php

namespace App\Services;

use App\Exceptions\ApiService\ApiTokenExpired;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Database\Eloquent\Collection;

class StatisticService
{
    /**
     * @var ApiService
     */
    private $apiService;

    public function __construct(ApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    public function getStatistics(array $parameters)
    {
        if (session()->has('failed')) {
            return [];
        }
        return $this->apiService->getStatistics(session('token'), $parameters);
    }

    /**
     * @param $stats
     * @return int
     */
    public function sumStatistics($stats)
    {
        $sum = 0;
        foreach ($stats as $stat) {
            $sum += $stat->price;
        }
        return $sum;
    }
}
