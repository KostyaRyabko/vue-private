<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\User;

class SellerService
{
    /**
     * @var ApiService
     */
    private $apiService;

    /**
     * SellerService constructor.
     * @param ApiService $apiService
     */
    public function __construct(ApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    /**
     * @return mixed
     * @throws \App\Exceptions\ApiService\ApiTokenExpired
     */
    public function getCustomers()
    {
        $customers = $this->apiService->getSellerCustomers(session('token'));

        Customer::truncate();
        $insertData = [];
        foreach ($customers as $customer) {
            $insertData[] = [
                'id' => $customer->id,
                'primary_id' => $customer->id,
                'name' => $customer->name,
                'orgnumber' => $customer->orgnumber,
                'vat' => $customer->vat,
                'invoice_email' => $customer->invoice_email,
                'address' => $customer->address,
                'zip' => $customer->zip,
                'city' => $customer->city,
                'email' => $customer->email,
                'primary_contact' => $customer->primary_contact,
                'created_at' => $customer->created_at,
                'customer_mail_contact' => $customer->customer_mail_contact,
                'extra_invoice_email' => $customer->extra_invoice_email,
            ];
        }
        Customer::insert($insertData);
        array_multisort($customers);
        uasort($customers, function ($a, $b) {
            return $a->name > $b->name;
        });
        return $customers;
    }

    /**
     * @throws \App\Exceptions\ApiService\ApiTokenExpired
     */
    public function setCustomerInfo()
    {

        $userInfo = $this->apiService->getUserInfo(session('token'));
        $user = session('user');
        $user->customer_id = $userInfo->customer->id;
        $user->customer = $userInfo->customer;
        $user->access_to_ws = (bool)($userInfo->access_to_ws ?? false);
        session()->put('user', $user);
    }
}
