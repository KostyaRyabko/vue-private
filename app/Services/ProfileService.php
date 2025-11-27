<?php

namespace App\Services;


use App\Exceptions\ApiService\ApiTokenExpired;

class ProfileService
{
    /**
     * @var ApiService
     */
    private $apiService;

    /**
     * ProfileService constructor.
     * @param ApiService $apiService
     */
    public function __construct(ApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    /**
     * @return mixed
     * @throws ApiTokenExpired
     */
    public function show()
    {
        return $this->apiService->getUserInfo(session('token'));
    }

    /**
     * @param int|null $contactId
     *
     * @return mixed
     * @throws ApiTokenExpired
     */
    public function showByContactId(int $contactId)
    {
        return $this->apiService->getContactById(session('token'), $contactId);
    }
}
