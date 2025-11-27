<?php

namespace App\Http\Controllers;

use App\Models\CRM\CrmCustomer;
use App\Services\SellerService;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    /**
     * @var SellerService
     */
    private $sellerService;

    /**
     * SellerController constructor.
     * @param SellerService $sellerService
     */
    public function __construct(SellerService $sellerService)
    {
        $this->sellerService = $sellerService;
    }

    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     * @throws \App\Exceptions\ApiService\ApiTokenExpired
     */
    public function customers()
    {
        return view('login.customer-list')->with([
            'customers' => $this->sellerService->getCustomers()
        ]);
    }

    /**
     * @param $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     * @throws \App\Exceptions\ApiService\ApiTokenExpired
     */
    public function setCustomer($id)
    {
        session()->put('customer_id', $id);
        if ($id != -1) {
            $this->sellerService->setCustomerInfo();
        }
        $customer = CrmCustomer::wherePrimaryId($id)->first();
        session()->put('company_id', $customer->company->id ?? null);
        return redirect(route(locale() . '.shop-index'));
    }
}
