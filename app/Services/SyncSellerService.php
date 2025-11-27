<?php

namespace App\Services;

use App\Models\User;

class SyncSellerService
{

    /**
     * @var ApiService
     */
    private $apiService;

    /**
     * SynchronizationCategoryService constructor.
     * @param ApiService $apiService
     */
    public function __construct(ApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    public function syncSeller()
    {
        $sellers = $this->apiService->getSellers();
        foreach ($sellers as $seller) {
            User::updateOrCreate(
                [
                    'primary_id' => $seller['id'],
                    'email' => $seller['email']
                ],
                [
                    'name' => $seller['name'],
                    'phone' => $seller['phone'],
                    'roles' => join(',', $seller['roles']),
                    'access_to_ws' => $seller['access_to_ws'],
                    'default_lager' => $seller['defaultLager'],
                    'default_lager_name' => $seller['defaultLagerName'],
                    'is_superadmin' => $seller['is_superadmin'],
                    'password' => $seller['password'],
                    'auth_token' => $seller['auth_token'],
                    'deleted_at' => !empty($seller['deleted_at']) ? $seller['deleted_at'] : null,
                    'color' => $seller['color'] ?? '',
                ]
            );
        }
    }
}
