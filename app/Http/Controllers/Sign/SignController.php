<?php

namespace App\Http\Controllers\Sign;

use App\Http\Controllers\Controller;
use App\Models\CRM\Contact;
use App\Models\CustomerRequest;
use App\Services\ApiService;
use App\Services\BankidService;
use App\Services\CreditSafeService;
use App\Services\CustomerService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SignController extends Controller
{


    public function index(): View
    {
        return view('sign.index');
    }

    public function doLogingBankid()
    {
        $bankIdService = new BankIdService();
        $data = $bankIdService->login();
        return response()->json($data);
    }

    private function processBankId($orderRef)
    {
        try {
            $bankIdService = new BankIdService();
            $status = $bankIdService->getBankidStatus($orderRef);
            if ($status['status'] != 'complete') {
                return ['complete' => false, 'status' => $status['status'], 'qr' => $status['qr']];
            } else {
                $request = new CustomerRequest();
                $request->ssn = $status['userInfo']->personalNumber;
                $request->name = $status['userInfo']->name;
                $request->token = Str::uuid();
                $request->status = 1;
                $request->save();

                return ['complete' => true, 'userInfo' => $status['userInfo'], 'qr' => $status['qr'], 'link' => route(locale() . '.sign.company', ['token' => $request->token])];
            }
        } catch (\Exception $ex) {
            return ['complete' => false, 'success' => false, 'status' => $ex->getMessage()];
        }
    }

    public function pollLogingBankid(Request $request)
    {
        try {
            $process = $this->processBankId($request->get('orderRef'));
            if (isset($process['qr'])) {
                if (!$process['complete']) {
                    return response()->json(['complete' => false, 'status' => $process['status'], 'qr' => $process['qr']]);
                } else {
                    return response()->json($process);
                }
            }
            return response()->json($process);

        } catch (\Exception $ex) {
            return response()->json(['success' => false, 'status' => $ex->getMessage()]);
        }

    }

    public function company($token, CreditSafeService $creditSafeService, ApiService  $apiService) :View
    {
        $request = CustomerRequest::where('token', $token)->firstOrFail();


        $companyInfo = $creditSafeService->getPersonBasicInfo($request->ssn);

        $companies = [];
        $was = [];

        if (count($companyInfo['data']['NewDataSet']['COMPANY_ENGAGEMENTS'])) {
            foreach ($companyInfo['data']['NewDataSet']['COMPANY_ENGAGEMENTS'] as $ce) {
                if (!isset($was[$ce['ORG_NUMBER']])) {
                    $was[$ce['ORG_NUMBER']] = 1;
                } else {
                    continue;
                }
                if (!empty($ce['TO_DATE'])) continue;

                if($creditSafeService->testIfNotLegal($ce['ORG_NUMBER'])) {
                    $companies[] = [
                        'name' => $ce['COMPANY_NAME'],
                        'id' => $ce['ORG_NUMBER'],
                    ];
                }
            }
        }


        return view('sign.company', compact('companies', 'request', 'token'));
    }


    public function form($token, $orgnumber, CreditSafeService $creditSafeService, ApiService  $apiService): View
    {
        $customer = CustomerRequest::where('token', $token)->firstOrFail();

        try {

            $d = $apiService->testCustomerOrgNumber($orgnumber);
            if($d) {
                return view('sign.exists', compact('customer', 'token'));
            }
        } catch (\Exception $ex) {        }

        $customer->company_number = $orgnumber;

        $company = $creditSafeService->getBasicCompanyInfo($customer->company_number);

        $resp = $company['data']['NewDataSet']['GETDATA_RESPONSE'];
        $customer->company_name = $resp['NAME'];
        $customer->company_address = $resp['ADDRESS'];
        $customer->company_zip = $resp['ZIPCODE'];
        $customer->company_city = $resp['TOWN'];
        $customer->company_info = json_encode($resp);
        $customer->save();


        return view('sign.form', compact('company', 'customer', 'token'));

    }

    public function done($token, Request $request, CreditSafeService $creditSafeService, CustomerService $customerService): View
    {
        $customer = CustomerRequest::where('token', $token)->firstOrFail();

        $result = $creditSafeService->calculateLimits($customer->company_number);

        $customerService->formatBeforeSafe($customer);

        $customer->company_rating = $result['company_rating'];
        $customer->company_credit_info = $result['csLimit'];
        $customer->status = 3;
        $customer->save();

        $customerData = [
            'customer' => [
                'name' => $customer->company_name,
                'email' => $request->get('email'),
                'orgnumber' => $customer->company_number,
                'vat' => '',
                'address' => $customer->company_address,
                'zip' => $customer->company_zip,
                'city' => $customer->company_city,
                'invoice_email' => $request->get('email_invoice'),
                'discount_group_id' => 6,
                'note' => 'Created by BankID by ' . $customer->name,
                'discount' => 0,
                'credit_max'=>$result['limit'],
                'limit'=>$result,
                'auto_invoice' => 2,
                'primary_contact' => 'Jonas Magnusson',
                'extra_invoice_email' => 0,
                'insurance' => 2,
            ],
            'contacts' => [
                [
                    'name' => $customer->name,
                    'phone_number' => $request->get('phone') ?? '',
                    'email' => $request->get('email') ?? '',
                    'type' => Contact::TYPE_PRIMARY,
                    'has_account' => 1,
                    'store_admin' => 1
                ]
            ]
        ];

        if ($request->get('colleagues') && count($request->get('colleagues'))) {

            $mapper = [];
            $c = 0;
            $input = [];
            foreach ($request->get('colleagues') as $colleague) {
                if (isset($colleague['name'])) $input['name'] = $colleague['name'];
                if (isset($colleague['email'])) $input['email'] = $colleague['email'];
                if (isset($colleague['phone'])) $input['phone'] = $colleague['phone'];
                $c++;
                if ($c == 3) {
                    $c = 0;
                    $mapper[] = $input;
                }
            }

            foreach ($mapper as $colleague) {
                $customerData['contacts'][] = [
                    'name' => $colleague['name'],
                    'phone_number' => $colleague['phone'] ?? '',
                    'email' => $colleague['email'] ?? '',
                    'type' => Contact::TYPE_OTHER,
                    'has_account' => 1,
                    'store_admin' => 0
                ];
            }

        }

        $error = false;
        $exists = false;
        $apiService = resolve(ApiService::class);
        try {
            $d = $apiService->createCustomerBankId($customerData);
            if (isset($d->exists)) {
                $error = true;
                $exists = true;
            }
            if (!$d->id) $error = true;
        } catch (\Exception $ex) {
            $error = true;
        }

        return view('sign.done', compact('customer', 'token', 'error', 'exists'));
    }


    public function getCsData($orgnumber, CreditSafeService $creditSafeService)
    {
        $numberStrf = trim(str_replace('-', '', $orgnumber));
        $limit = $creditSafeService->calculateLimits($numberStrf);

        print json_encode($limit);

    }

}
