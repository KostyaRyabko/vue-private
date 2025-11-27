<?php

declare(strict_types=1);

namespace App\Services\CRM;

use App\Services\ApiService;

class ObjectService
{
    /**
     * @var ApiService
     */
    private $apiService;

    /**
     * ObjectService constructor.
     * @param ApiService $apiService
     */
    public function __construct(ApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    public function getObjectsInfo(array $ids)
    {
        return $this->apiService->getObjectsInfo(session('token'), $ids);
    }
}
