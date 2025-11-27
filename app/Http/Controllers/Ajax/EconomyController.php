<?php

namespace App\Http\Controllers\Ajax;

use App\Exceptions\ApiService\ApiTokenExpired;
use App\Models\CRM\Company;
use App\Services\Core\PaginationService;
use App\Services\EconomyService;
use App\Services\ProfileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EconomyController
{
    private $economyService;
    private $profileService;
    private $paginationService;

    public function __construct(
        EconomyService $economyService,
        ProfileService $profileService,
        PaginationService $paginationService
    ) {
        $this->economyService = $economyService;
        $this->profileService = $profileService;
        $this->paginationService = $paginationService;
    }

    /**
     * @throws ApiTokenExpired
     */
    public function list(Request $request): JsonResponse
    {
        $params = $request->all();
        if (isset($params['statusesData'])) {
            $params['statusesData'] = \explode(',', $params['statusesData']);
        }
        if (isset($params['typesData'])) {
            $params['typesData'] = \explode(',', $params['typesData']);
        }

        $invoicesData = $this->economyService->maybeGetFilteredListing($params);

        return response()->json([
            'invoices' => $this->paginationService->getCustomPaginationFromParameters($params, $invoicesData->totalCountInvoices, $invoicesData->invoices),
            'statuses' => $this->economyService->getStatusesMapper(),
            'types' => $this->economyService->getTypesMapper(),
            'limits' => $invoicesData->limit,
            'customer' => $invoicesData->customer,
            'userData' => $this->profileService->show(),
            'sellers' => Company::getAttachedSellers(1)->toArray(),
        ]);
    }
}
