<?php

namespace App\Services\CRM;

use App\Http\Controllers\CRM\CallListController;
use App\Models\CRM\Company;
use App\Models\CRM\Contact;
use App\Models\CRM\CrmCustomer;
use App\Models\CRM\CrmUserCompanies;
use App\Models\CRM\Status;
use App\Models\DiscountGroup;
use App\Models\User;
use App\Services\ApiService;
use App\Models\Traits\UserLogTrait;
use CurrentSeller;
use Illuminate\Support\Facades\DB;

/**
 * SyncCustomerService
 */
class SyncCustomerService
{
    use UserLogTrait;

    /**
     * @var ApiService
     */
    private $apiService;

    /**
     * @var CrmCustomer $customer
     */
    private $customer;

    /**
     * @var Company $company
     */
    private $company;

    private $clientStatus;
    private $jonas;

    /**
     * SyncCustomerService constructor.
     * @param ApiService $apiService
     */
    public function __construct(ApiService $apiService)
    {
        $this->apiService = $apiService;
        $this->clientStatus = Status::where('status_in_customer', '=', 1)->first();
        $this->jonas = User::wherePrimaryId(146)->first();
    }

    public function progress($customer)
    {
        $this->setCustomerAndCompany($customer);
        $this->company->update([
            'custom_status_id' => $this->clientStatus->id ?? null,
            'name' => $customer['name'],
            'email' => $customer['email'],
            'org_number' => $customer['orgnumber'],
            'vat_number' => $customer['vat'],
            'fakturamail' => $customer['invoice_email'],
            'utd_adress' => $customer['address'],
            'postnr_utd_adress' => $customer['zip'],
            'postort_utd_adress' => $customer['city'],
            'comment' => $customer['note'],
            'discount_group_id' => $customer['discount_group_id'],
            'in_customer' => CallListController::IN_CUSTOMER_COMPANY,
            'deleted_at' => !empty($customer['deleted_at']) ? $customer['deleted_at'] : null,
        ]);
        $this->customer->update(
            [
                'name' => $customer['name'],
                'orgnumber' => $customer['orgnumber'],
                'vat' => $customer['vat'],
                'comment' => $customer['note'],
                'invoice_email' => $customer['invoice_email'],
                'address' => $customer['address'],
                'zip' => $customer['zip'],
                'city' => $customer['city'],
                'email' => $customer['email'],
                'primary_contact' => $customer['primary_contact'],
                'created_at' => $customer['created_at'],
                'customer_mail_contact' => $customer['customer_mail_contact'],
                'extra_invoice_email' => $customer['extra_invoice_email'],
                'deleted_at' => !empty($customer['deleted_at']) ? $customer['deleted_at'] : null,
                'is_blocked' => $customer['is_blocked'],
                'is_blocked_text' => $customer['is_blocked_text'],
            ]
        );
        if (isset($customer['contacts']) && !empty($customer['contacts'])) {
            foreach ($customer['contacts'] as $contact) {
                if (!empty($contact['email']) && !empty($contact['phone'])) {
                    $this->company->contacts()->withTrashed()->updateOrCreate(
                        [
                            'primary_id' => $contact['id']
                        ],
                        [
                            'email' => $contact['email'],
                            'name' => $contact['name'],
                            'account_type' => $contact['account_type'] ?? 0,
                            'has_account' => (bool)($contact['has_account'] ?? 0),
                            'store_admin' => (bool)($contact['is_shop_admin'] ?? 0),
                            'phone_number' => $contact['phone'],
                            'type' => (int)$contact['contact_type'],
                            'deleted_at' => !empty($contact['deleted_at']) ? $contact['deleted_at'] : null,
                        ]
                    );

                    if (Contact::wherePrimaryId($contact['id'])->first() === null) {
                        $this->userLog(
                            ['id' => $contact['id']],
                            ['contact_name' => $contact['name']],
                            'company',
                            "Automatic",
                            CallListController::ACTION_CREATE,
                            CallListController::IMPORT_MAIN_SYSTEM,
                            'contact');
                    }
                }
            }
        }

        if (!empty($customer['sellers'])) {
            $this->company->sellers()->detach();
            foreach ($customer['sellers'] as $sell) {
                $user = User::wherePrimaryId($sell['user_id'])->first();
                if ($user) {
                    CrmUserCompanies::updateOrCreate(
                        [
                            'user_id' => $user->id,
                            'company_id' => $this->company->id
                        ],
                        [
                            'is_primary' => (int)$sell['is_primary']
                        ]
                    );
                }
            }
        } else {
            if (!CrmUserCompanies::whereCompanyId($this->company->id)->exists()) {
                CrmUserCompanies::create([
                    'user_id' => $this->jonas->id,
                    'company_id' => $this->company->id,
                    'is_primary' => 1
                ]);
            }
        }
    }

    /**
     * @param $name
     * @return Company
     */
    private function createCompany($name): Company
    {

        return Company::create([
            'name' => $name,
            'custom_status_id' => $this->clientStatus->id ?? null,
            'in_customer' => CallListController::IN_CUSTOMER_COMPANY
        ]);
    }

    /**
     * @param $customerData
     */
    private function setCustomerAndCompany($customerData): void
    {
        $customer = CrmCustomer::withTrashed()->wherePrimaryId($customerData['id'])->first();
        if ($customer) {
            $company = $customer->company;
            if (!$company) {
                $company = Company::firstCompanyByName($customerData['name']);
                if ($company) {
                    $customer1 = $company->customer;
                    if ($customer1 && $customer1->company_id !== $company->id) {
                        $company = $this->createCompany($customerData['name']);
                    }
                } else {
                    $company = $this->createCompany($customerData['name']);
                }
                $customer->company_id = $company->id;
                $customer->save();
            }
        } else {
            $company = Company::firstCompanyByName($customerData['name']);
            if (!$company) {
                $company = $this->createCompany($customerData['name']);
            }
            $customer = CrmCustomer::withTrashed()->where('name', '=', $customerData['name'])->first();
            if ($customer && is_null($customer->company_id) && is_null($customer->primary_id)) {
                $customer->company_id = $company->id;
                $customer->primary_id = $customerData['id'];
                $customer->save();
            } else {
                $customer = CrmCustomer::create([
                    'primary_id' => $customerData['id'],
                    'company_id' => $company->id,
                    'name' => $customerData['name'],
                    'orgnumber' => $customerData['orgnumber'],
                    'vat' => $customerData['vat'],
                    'invoice_email' => $customerData['invoice_email'],
                    'address' => $customerData['address'],
                    'zip' => $customerData['zip'],
                    'city' => $customerData['city'],
                    'email' => $customerData['email'],
                    'primary_contact' => $customerData['primary_contact'],
                    'created_at' => $customerData['created_at'],
                    'customer_mail_contact' => $customerData['customer_mail_contact'],
                    'extra_invoice_email' => $customerData['extra_invoice_email'],
                    'comment' => $customerData['note'],
                    'deleted_at' => !empty($customerData['deleted_at']) ? $customerData['deleted_at'] : null
                ]);
            }
        }
        $this->customer = $customer;
        $this->company = $company;
    }

    public function sync(): void
    {
        $customers = $this->apiService->syncCustomers();
        foreach ($customers as $customer) {
            $this->progress($customer);
        }
    }

    /**
     * @throws \Exception
     */
    public function syncByCustomerId(int $id): void
    {
        $customer = $this->apiService->getCustomer($id);
        $this->progress($customer);
    }

    public function syncDiscountGroups()
    {
        DB::beginTransaction();
        $groups = $this->apiService->getDiscountGroups();
        $nowGroups = DiscountGroup::all();
        $map = [];     $toDelete = [];
        foreach ($nowGroups as $group) {
            $map[$group->primary_id] = $group;
            $toDelete[$group->primary_id] = true;
        }

        foreach ($groups as $group) {
            if(isset($map[$group['_Id']])) {
                $modelGroup = $map[$group['_Id']];
                $toDelete[$group['_Id']] = false;
            } else {
                $modelGroup = new DiscountGroup();
                $modelGroup->primary_id = $group['_Id'];
            }
            $modelGroup->name = $group['name'];
            $modelGroup->ground = $group['ground'];
            $modelGroup->save();
        }

        foreach ($toDelete as $primary => $value) {
            if($value) {
                $map[$primary]->delete();
            }
        }

        DB::commit();

    }
}
