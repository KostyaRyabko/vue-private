<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\CRM\SyncCustomerService;
use Illuminate\Http\Request;

class SyncCustomerController extends Controller
{
    /**
     * @var SyncCustomerService
     */
    private $syncCustomerService;

    /**
     * SyncCustomerController constructor.
     * @param SyncCustomerService $syncCustomerService
     */
    public function __construct(SyncCustomerService $syncCustomerService)
    {
        $this->syncCustomerService = $syncCustomerService;
    }

    /**
     * @param Request $request
     */
    public function index(Request $request): void
    {
        $this->syncCustomerService->progress($request->all());
    }
}
