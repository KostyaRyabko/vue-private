<?php

namespace App\Services;

use App\Exceptions\ApiService\ApiTokenExpired;
use App\Exceptions\ApiService\CreateOrderException;
use App\Models\CRM\Contact;
use App\Models\CustomerRequest;
use App\Models\Product;
use App\Services\CRM\ContactService;

class CustomerService
{
    /**
     * @var ApiService
     */
    private $apiService;

    /**
     * @var ContactService
     */
    private $contactService;

    /**
     * ProfileService constructor.
     * @param ApiService $apiService
     */
    public function __construct(ApiService $apiService, ContactService $contactService)
    {
        $this->apiService = $apiService;
        $this->contactService = $contactService;
    }

    /**
     * @param array $parameters
     *
     * @return mixed
     * @throws ApiTokenExpired
     */
    public function getObjects(array $parameters = [])
    {
        return $this->apiService->getCustomerObjects(session('token'), $parameters);
    }

    public function getArchivedObjects(array $parameters = [])
    {
        return $this->apiService->getCustomerArchivedObjects(session('token'), $parameters);
    }

    /**
     * @return mixed
     * @throws ApiTokenExpired
     */
    public function getFilteredObjects()
    {
        return $this->apiService->getCustomerFilteredObjects(session('token'));
    }

    /**
     * @return mixed
     * @throws ApiTokenExpired
     */
    public function getContacts()
    {
        return $this->contactService->getCustomersContacts();
    }

    /**
     * @param array $objects
     *
     * @return array
     */
    public function getContactsWithObject(array $objects): array
    {
        return $this->contactService->getCustomersContactsWithObjects($objects);
    }

    /**
     * @param array $parameters
     *
     * @return array
     * @throws ApiTokenExpired
     */
    public function getContactsWithObjects(array $parameters): array
    {
        $objects = $this->getObjects();

        return $this->contactService->getContactsWithObjects($objects, $parameters);
    }

    /**
     * @param $id
     * @param string $dateFrom
     * @param string $dateTo
     * @return array
     * @throws ApiTokenExpired
     */
    public function getObjectInfo($id, $dateFrom = '', $dateTo = '')
    {
        $countHyra = 0;
        $sumHyra = 0;
        $countMaterial = 0;
        $sumMaterial = 0;

        $objectInfo = $this->apiService->getObjectInfo(session('token'), $id, $dateFrom, $dateTo);
//        dd($objectInfo);
        if (!empty($objectInfo['formatted'])) {
               $objectInfo['formatted'] = collect($this->checkPresenseInBase($objectInfo['formatted']))
                   ->sortBy('product');
        }

        foreach ($objectInfo['formatted'] as $element) {
            if ($element['type'] != Product::MATERIAL_TYPE) {
                $countHyra++;
                $sumHyra += floatval($element['sum']);
            } else {
                $countMaterial++;
                $sumMaterial += floatval($element['sum']);
            }
        }

        if (isset($objectInfo['insurance']) && !empty($objectInfo['insurance'])
            && intval($objectInfo['insurance']['price']) > 0) {
            $sumHyra += floatval($objectInfo['insurance']['sum']);
        }

        return [$objectInfo, $countHyra, $sumHyra, $countMaterial, $sumMaterial, $objectInfo['closedDate'] ?? ''];
    }

    /**
     * @param $id
     * @return mixed
     * @throws ApiTokenExpired
     */
    public function getRentedTools($id)
    {
        return $this->apiService->getRentedTools(session('token'), $id);
    }

    public function moveRents(array $data)
    {
        return $this->apiService->moveRents(session('token'), $data);
    }

    /**
     * Check if there is a product in the database
     * @param $items
     * @return array
     */
    private function checkPresenseInBase($items)
    {
        $newArray = [];
        foreach ($items as $key => $item) {
            $newArray[$key] = $item;
            if (Product::where('primary_id', $item['id'])->exists()) {
                $newArray[$key]['presense']= true;
            }
        }
        return $newArray;
    }

    /**
     * @param $id
     * @param string $dateFrom
     * @param string $dateTo
     * @return mixed
     * @throws ApiTokenExpired
     */
    public function getOrders($id, $dateFrom = '', $dateTo = '')
    {
        return $this->apiService->getOrderList(session('token'), $id, $dateFrom, $dateTo);
    }

    /**
     * @param $name
     * @param $address
     * @param $postnummer
     * @param $ort
     * @param $customer_contact_id
     * @return mixed
     * @throws CreateOrderException
     */
    public function createObject($name, $address, $postnummer, $ort, $customer_contact_id)
    {
        return $this->apiService->createObject(session('token'), $name, $address, $postnummer, $ort, $customer_contact_id);
    }

    /**
     * @param int $id
     *
     * @return null
     */
    public function removeContact(int $id)
    {
        return $this->contactService->removeContact($id);
    }

    /**
     * @param $id
     * @return mixed
     * @throws CreateOrderException
     */
    public function closeObject($id)
    {
        return $this->apiService->closeObject(session('token'), $id);
    }

    /**
     * @param $id
     * @return mixed
     * @throws CreateOrderException
     */
    public function restoreObject($id)
    {
        return $this->apiService->restoreObject(session('token'), $id);
    }

    /**
     * @param string $name
     * @param string $email
     * @param string $phone
     * @param int    $type
     * @param int    $hasAccount
     * @param int    $isShopAdmin
     *
     * @return Contact
     */
    public function createContact(string $name, string $email, string $phone, int $type, int $hasAccount, int $isShopAdmin, $contactType): Contact
    {
        return $this->contactService->create($name, $email, $phone, $type, $hasAccount, $isShopAdmin, $contactType);
    }

    /**
     * @param int    $primaryId
     * @param string $name
     * @param string $email
     * @param string $phone
     * @param int    $type
     * @param int    $hasAccount
     * @param int    $isShopAdmin
     *
     * @return Contact|null
     * @throws CreateOrderException
     */
    public function editContact(int $primaryId, string $name, string $email, string $phone, int $type, int $hasAccount, int $isShopAdmin, $contactType): ?Contact
    {
        $this->apiService->editContact(session('token'), $primaryId, $name, $email, $phone, $type, $hasAccount, $isShopAdmin, $contactType);

        return $this->contactService->editContact($primaryId, $name, $email, $phone, $type, $hasAccount, $isShopAdmin, $contactType);
    }

    /**
     * @param int    $primaryId
     * @param string $name
     * @param string $email
     * @param string $phone
     *
     * @return Contact|null
     * @throws \App\Exceptions\ApiService\CustomerContactException
     */
    public function updateContactInfo(int $primaryId, string $name, string $email, string $phone): ?Contact
    {
        $this->apiService->updateContactInfo(session('token'), $primaryId, $name, $email, $phone);

        return $this->contactService->editContact($primaryId, $name, $email, $phone);
    }

    /**
     * @param $object_id
     * @param $contact_id
     * @return mixed
     * @throws \App\Exceptions\ApiService\RemoveContactException
     */
    public function changeContactInObject($object_id, $contact_id)
    {
        return $this->apiService->changeContactInObject(session('token'), $object_id, $contact_id);
    }

    /**
     * @param $object_id
     * @param $contact_id
     * @param $name
     * @param $address
     * @param $postnummer
     * @param $ort
     * @return mixed
     * @throws \App\Exceptions\ApiService\RemoveContactException
     */
    public function updateObjectInfo($object_id, $contact_id, $name, $address, $postnummer, $ort)
    {
        return $this->apiService->updateObjectInfo(session('token'), $object_id, $contact_id, $name, $address, $postnummer, $ort);
    }

    /**
     * @param $object_id
     * @param $secondaryContacts
     * @return mixed
     * @throws \App\Exceptions\ApiService\RemoveContactException
     */
    public function changeSecondaryContactInObject($object_id, $secondaryContacts)
    {
        return $this->apiService->changeSecondaryContactInObject(session('token'), $object_id, $secondaryContacts);
    }

    /**
     * @param CustomerRequest $model
     *
     * @return void
     */
    public function formatBeforeSafe(CustomerRequest $model): void
    {
        $model->name = ucwords(strtolower($model->name));
        $model->company_city = \ucfirst(strtolower($model->company_city));
        $model->company_address = \ucfirst(strtolower($model->company_address));
    }
}
