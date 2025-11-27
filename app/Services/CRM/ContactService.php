<?php


namespace App\Services\CRM;


use App\Helpers\Helper;
use App\Models\CRM\Contact;
use App\Models\CRM\CrmCustomer;
use App\Models\CRM\CrmCustomer as Customer;
use App\Services\ApiService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;

class ContactService
{
    private $apiService;

    public function __construct(ApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    public function create(string $name, string $email, string $phone, int $type, int $hasAccount, int $storeAdmin, $contactType): Contact
    {
        $contactResponse = $this->apiService->createContact(session('token'), $name, $email, $phone, $type, $hasAccount, $storeAdmin, $contactType);

        $contact = new Contact();
        $customer = CrmCustomer::where('primary_id', session('user')->customer->id)->first();
        $company_id = $customer->company->id;
        $contact->name = $contactResponse->name;
        $contact->email = $contactResponse->email;
        $contact->phone_number = $contactResponse->phone;
        $contact->type = $contactResponse->contact_type;
        $contact->has_account = $contactResponse->hasAccount;
        $contact->store_admin = $contactResponse->is_shop_admin;
        $contact->company_id = $company_id;
        $contact->primary_id = $contactResponse->id;
        $contact->account_type = $contactType;
        $contact->save();

        return $contact;
    }

    private function syncContacts() {
        $customer = CrmCustomer::where('primary_id', session('user')->customer->id)->first();
        if($customer) {

        }
    }

    public function getCustomersContacts(array $parameters = [])
    {
        $contacts = $this->apiService->getCustomerContacts(session('token'), $parameters);
        $map = [];
        foreach ($contacts as $contact) {
            $contact->primary_id = $contact->id;
            $contact->phone_number  = $contact->phone;

            $map[] = $contact;
        }

        return $map;
    }

    public function getCustomersContactsWithObjects(array $objects)
    {
        $contacts = $this->getCustomersContacts();

        $contactsWithIdKey = [];
        foreach ($contacts as $contact) {
            $contact->object_name = null;
            $contact->object_id = null;
            $contactsWithIdKey[$contact->id] = $contact;
        }

        foreach ($objects as $object) {
            if (isset($object->contact_id) && isset($contactsWithIdKey[$object->contact_id])) {
                $contactNeeded = $contactsWithIdKey[$object->contact_id];
                $contactNeeded->object_name = $object->name;
                $contactNeeded->object_id = $object->id;
            }
        }

        return \array_values($contactsWithIdKey);
    }

    /**
     * @param array $objects
     * @param array $parameters
     *
     * @return array
     */
    public function getContactsWithObjects(array $objects, array $parameters): array
    {
        $contacts = $this->getCustomersContacts($parameters);

        $contactsWithIdKey = [];
        foreach ($contacts as $contact) {
            $contact->objects = [];
            $contactsWithIdKey[$contact->id] = $contact;
        }

        foreach ($objects as $object) {
            if (isset($object->contact_id, $contactsWithIdKey[$object->contact_id])) {
                $contactNeeded = $contactsWithIdKey[$object->contact_id];
                $contactNeeded->objects[$object->id] = [
                    'id' => $object->id,
                    'name' => $object->name,
                ];
            }
        }

        return \array_values($contactsWithIdKey);
    }

    public function removeContact(int $id)
    {
        $contact = Contact::wherePrimaryId($id)->first();

        $this->apiService->removeContact(session('token'), $id);

        $contact->delete();
    }

    public function checkIfPrimaryOrSecondary($id) {
        $contact = Contact::wherePrimaryId($id)->first();
    }

    /**
     * @param $id
     * @param $name
     * @param $email
     * @param $phone
     * @param $type
     * @param $hasAccount
     * @param $storeAdmin
     *
     * @return Contact|\Illuminate\Database\Eloquent\Builder|Model|object|null
     */
    public function editContact($id, $name, $email, $phone, $type = null, $hasAccount = null, $storeAdmin = null, $contactType): Contact
    {
        $contact = Contact::wherePrimaryId($id)->first();
        $contact->name = $name;
        $contact->email = $email;
        $contact->phone_number = $phone;
        $contact->has_account = $hasAccount;
        $contact->store_admin = $storeAdmin;
        $contact->account_type = $contactType;

        if (isset($type)) {
            $contact->type = $type;
        }

        if (isset($hasAccount)) {
            $contact->has_account = $hasAccount;
        }

        if (isset($storeAdmin)) {
            $contact->store_admin = $storeAdmin;
        }

        $contact->save();

        return $contact;
    }

}
