<?php

namespace App\Http\Controllers\Ajax;

use App\Exceptions\ApiService\CreateOrderException;
use App\Helpers\Helper;
use App\Http\Controllers\CRM\CallListController;
use App\Models\CRM\Company;
use App\Models\CRM\Contact;
use App\Models\CRM\CrmCustomer;
use App\Models\Traits\UserLogTrait;
use App\Services\ApiService;
use App\Services\CustomerService;
use App\Services\ProfileService;
use CurrentSeller;
use \Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController
{
    use UserLogTrait;

    /**
     * @var CustomerService
     */
    private $customerService;
    /**
     * @var ProfileService
     */
    private $profileService;

    /**
     * @var string[]
     */
    public $helperHistory = [
        'name' => 'Företagsnamn',
        'phone' => 'Telefon',
        'utd_adress' => 'Utd.adress',
        'postort_utd_adress' => 'Postort.utd.adress',
        'email' => 'E-postadress',
        'org_number' => 'Organisationsnummer',
        'postnr_utd_adress' => 'Postnr.utd.adress',
        'fakturamail' => 'Fakturamail',
        'vat_number' => 'Momsregistreringsnummer',
        'comment' => 'Kommentar',
    ];

    public function __construct(CustomerService $customerService, ProfileService $profileService)
    {
        $this->customerService = $customerService;
        $this->profileService = $profileService;
    }

    /**
     * @param Request $request
     *
     * @return JsonResponse
     * @throws \App\Exceptions\ApiService\ApiTokenExpired
     */
    public function getInfo(): JsonResponse
    {
        $profile = $this->profileService->show();

        return $this->returnUserInfo($profile);
    }

    /**
     * @param Request $request
     *
     * @return JsonResponse
     * @throws \App\Exceptions\ApiService\ApiTokenExpired
     */
    public function getContact(int $int): JsonResponse
    {
        $profile = $this->profileService->showByContactId($int);

        return $this->returnUserInfo($profile);
    }

    /**
     * @return JsonResponse
     */
    public function current(): JsonResponse
    {
        $userSession = session()->get('user');

        if (!$userSession) {
            return response()->json([
                'success' => false,
            ]);
        }

        return response()->json([
            'success' => true,
            'currentUser' => $userSession,
        ]);
    }

    /**
     * @param Request $request
     *
     * @return JsonResponse
     * @throws CreateOrderException
     */
    public function updateCompany(Request $request)
    {
        $userSession = session()->get('user');
        $model = Company::findOrFail($request->id);
        $original = $model->getOriginal();
        $model->name = $request->name ?? null;
        $model->utd_adress = $request->utd_adress ?? null;
        $model->postort_utd_adress = $request->postort_utd_adress ?? null;
        $model->email = $request->email ?? null;
        $model->postnr_utd_adress = $request->postnr_utd_adress ?? null;
        $model->fakturamail = $request->company_invoice_email ?? $request->fakturamail ?? null;
        $model->vat_number = $request->vat_number ?? null;
        $model->extra_fakturamail = $request->company_invoice_extra_email ?? null;

        if ($request->has('comment')) {
            $model->comment = $request->post('comment');
        }

        $model->save();

        /** @var CrmCustomer $customer */
        if ($customer = $model->customer) {
            $customer->name = $model->name;
            $customer->address = $model->utd_adress;
            $customer->city = $model->postort_utd_adress;
            $customer->zip = $model->postnr_utd_adress;
            $customer->orgnumber = $model->org_number;
            $customer->invoice_email = $model->fakturamail;
            $customer->vat = $model->vat_number;
            $customer->save();
            $apiService = resolve(ApiService::class);
            $customerData = [
                'customer' => [
                    'id' => $customer->primary_id,
                    'name' => $model->name ?? '',
                    'email' => $model->email ?? '',
                    'vat' => $model->vat_number ?? '',
                    'address' => $model->utd_adress ?? '',
                    'zip' => $model->postnr_utd_adress ?? '',
                    'city' => $model->postort_utd_adress ?? '',
                    'invoice_email' => $model->fakturamail ?? '',
                ]
            ];
            $customerData['customer']['extra_invoice_email'] = $request->company_invoice_extra_email ?? '';

            $rabatdata = [];
            if (isset($request->rabattypes) && !empty($request->rabattypes)) {
                foreach ($request->rabattypes as $item) {
                    $rabatdata[$item] = [
                        'group' => (isset($request->rabattgroups) && !empty($request->rabattgroups) && isset($request->rabattgroups[$item])) ? $request->rabattgroups[$item] : 0,
                        'priority' => (isset($request->rabattpriorities) && !empty($request->rabattpriorities) && isset($request->rabattpriorities[$item])) ? $request->rabattpriorities[$item] : 0,
                        'customer' => $customer->primary_id
                    ];
                }
            }

            $customerData['customer']['rabattData'] = $rabatdata;

            $apiService->editCustomer($customerData, session('token'));
        }

        $this->userLog(
            $this->historyAdapter($original, $this->helperHistory),
            $model->getChanges(),
            'company',
            CurrentSeller::user()->name ?? $customer->name,
            CallListController::ACTION_UPDATE,
            CallListController::EDIT_COMPANY, 'company'
        );

        $userSession->customer->name = $model->name;
        $userSession->customer->orgnumber = $model->org_number;
        $userSession->customer->vat = $model->vat_number;
        $userSession->customer->invoice_email = $model->fakturamail;
        $userSession->customer->extra_invoice_email = $model->fakturamail;
        $userSession->customer->address = $model->utd_adress;
        $userSession->customer->zip = $model->postnr_utd_adress;
        $userSession->customer->city = $model->postort_utd_adress;
        $userSession->customer->email = $model->email;
        request()->session()->put('user', $userSession);

        return response()->json();
    }

    /**
     * @param $profile
     *
     * @return JsonResponse
     */
    private function returnUserInfo(object $profile): JsonResponse
    {
        if ($profile->customer) {
            $customer = CrmCustomer::where([['primary_id', '=', $profile->customer->id]])->first();
        }

        return response()->json([
            'profile' => $profile,
            'titles' => Contact::listTitles(),
            'roles' => Contact::listUserRoles(),
            'customer' => $customer ?? null,
            'company' => $customer->company ?? null,
        ]);
    }
}

