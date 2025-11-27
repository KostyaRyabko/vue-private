<?php

namespace App\Services;

use App\Exceptions\ApiService\ApiTokenExpired;
use App\Exceptions\ApiService\ChangePasswordException;
use App\Exceptions\ApiService\CreateOrderException;
use App\Exceptions\ApiService\CustomerContactException;
use App\Exceptions\ApiService\LoginException;
use App\Exceptions\ApiService\MoveRentsException;
use App\Exceptions\ApiService\RemoveContactException;
use App\Exceptions\ApiService\ResetPasswordException;
use App\Exceptions\ApiService\StatisticImpossibleToCountException;
use App\Models\CRM\Contact;
use App\Services\CartService;
use App\Helpers\Helper;
use App\Models\Product;
use App\Services\Core\PaginationService;
use App\Services\DTO\DriverOrder\AssignOrderToDriverDTO;
use App\Services\DTO\CreateOrderDTO;
use App\Services\DTO\DriverOrder\DriverDTO;
use App\Services\DTO\DriverOrder\DriverOrderDTO;
use App\Services\DTO\ReturnOrderDTO;
use Bugsnag\BugsnagLaravel\Facades\Bugsnag;
use Dompdf\Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Collection;
use Psr\Http\Message\ResponseInterface;

class ApiService
{
    public const SHIPPING_RET = 'RET';
    public const SHIPPING_LEV = 'LEV';

    /**
     * @var Client
     */
    private $client;

    /**
     * @var array
     */
    private $params;

    /**
     * ApiService constructor.
     * @param Client $client
     */
    public function __construct(Client $client)
    {
        $this->client = $client;
        $this->params = [
            'headers' => [
                'Content-Type' => 'application/x-www-form-urlencoded',
                'bel-api' => config('api-service.bel-api')
            ]
        ];
    }


    public function testCustomerOrgNumber($data)
    {
        $this->params['form_params'] = ['orgnumber'=>$data];

        try {
            $response = $this->makeRequest('POST', $this->getComponentUrl('CRM/BankId/testOrgNumber'));
        } catch (\Exception $exception) {
            throw new CreateOrderException($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    public function createCustomerBankId($data)
    {
        $this->params['form_params'] = $data;

        try {
            $response = $this->makeRequest('POST', $this->getComponentUrl('CRM/BankId/create'));
        } catch (\Exception $exception) {
            throw new CreateOrderException($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    public function createCustomer($data, $token)
    {
        $this->params['form_params'] = $data;

        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('CRM/Customer/create'), $token);
        } catch (\Exception $exception) {
            throw new CreateOrderException($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    public function getCustomerRabatts($token, $id) {
        $this->params['form_params'] = [
            'id' => $id
        ];

        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('User/getActiveRabattData'), $token);
        } catch (\Exception $exception) {
            throw new CreateOrderException($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    public function updateCustomerDiscounts($token, $id, $data) {
        $this->params['form_params'] = [
            'id' => $id,
            'data' => $data
        ];

        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('User/updateActiveRabattData'), $token);
        } catch (\Exception $exception) {
            throw new CreateOrderException($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    public function getCompanyTypes($token)
    {
        try {
            $response = $this->makeRequest('POST', $this->getComponentUrl('User/types'));

        } catch (\Exception $exception) {
            \Log::info('Customer/types  ' . $exception->getMessage());
            throw new \Exception($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response, true);
    }

    public function syncCustomerSeller($token, $customerId, $sellerId, $isPrimary = 0, $action = 'attach')
    {
        $this->params['form_params']['customer_id'] = $customerId;
        $this->params['form_params']['seller_id'] = $sellerId;
        $this->params['form_params']['is_primary'] = $isPrimary;
        $this->params['form_params']['action'] = $action;

        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('CRM/Customer/syncSeller'), $token);
        } catch (\Exception $exception) {
            throw new CreateOrderException($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    public function editCustomer($data, $token)
    {
        $this->params['form_params'] = $data;

        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('CRM/Customer/edit'), $token);
        } catch (\Exception $exception) {
            throw new CreateOrderException($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }
    /**
     * @return mixed
     * @throws \Exception
     */
    public function getSellers()
    {
        try {
            $response = $this->makeRequest('POST', $this->getComponentUrl('User/sellers'));
        } catch (\Exception $exception) {
            \Log::info('User/sellers  ' . $exception->getMessage());
            throw new \Exception($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response, true);
    }
    /**
     * @return mixed
     * @throws \Exception
     */
    public function getSellersCount()
    {
        try {
            $response = $this->makeRequest('POST', $this->getComponentUrl('User/sellersCount'));
        } catch (\Exception $exception) {
            \Log::info('User/sellers  ' . $exception->getMessage());
            throw new \Exception($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response, true);
    }

    /**
     * @return mixed
     * @throws \Exception
     */
    public function syncCustomers()
    {
        try {
            $response = $this->makeRequest('POST', $this->getComponentUrl('User/customers'));
        } catch (\Exception $exception) {
            \Log::info('User/customers  ' . $exception->getMessage());
            throw new \Exception($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response, true);
    }

    /**
     * @return mixed
     * @throws \Exception
     */
    public function getCustomer(int $id)
    {
        try {
            $this->params['form_params']['customer_id'] = $id;

            $response = $this->makeRequest('POST', $this->getComponentUrl('User/customer'));
        } catch (\Exception $exception) {
            \Log::info('User/customers  ' . $exception->getMessage());
            throw new \Exception($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response, true);
    }

    /**
     * @return mixed
     * @throws \Exception
     */
    public function getDiscountGroups()
    {
        try {
            $response = $this->makeRequest('GET', $this->getComponentUrl('CRM/DiscountGroup/list'));
        } catch (\Exception $exception) {
            \Log::info('CRM/DiscountGroup/list  ' . $exception->getMessage());
            throw new \Exception($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response, true);
    }

    /**
     * @param array $ids
     * @return mixed
     * @throws ApiTokenExpired
     */
    public function getProductParameters(array $ids)
    {
        if (!empty($ids)) {
            $this->params['form_params']['ids'] = $ids;
        }

        try {
            $response = $this->makeRequest('POST', $this->getComponentUrl('Inventory/productParameters'));
        } catch (\Exception $exception) {
            \Log::info('Inventory/productParameters  ' . $exception->getMessage());
            throw new ApiTokenExpired($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response, true);
    }

    /**
     * @param $token
     * @param $userData
     * @param $meetDate
     * @return mixed
     * @throws CreateOrderException
     */
    public function dataSpecialUser($token, $userData, $meetDate)
    {
        if (!empty($userData)) {
            $this->params['form_params']['userData'] = $userData;
            $this->params['form_params']['meetDate'] = $meetDate;
        }

        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Contact/userMeet'), $token);
        } catch (\Exception $exception) {
            throw new CreateOrderException($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    /**
     * @param string $productId
     * @return mixed
     * @throws ApiTokenExpired
     */
    public function getProductStock(string $productId)
    {
        if (!empty($productId)) {
            $this->params['form_params']['productId'] = $productId;
        }

        try {
            $response = $this->makeRequest('POST', $this->getComponentUrl('Inventory/productStock'));
        } catch (\Exception $exception) {
            \Log::info('Inventory/productStock  ' . $exception->getMessage());
            throw new ApiTokenExpired($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response, true);
    }

    /**
     * TODO old method live statistics
     * @param $interval
     * @return mixed
     */
    public function income($interval)
    {
        try {
            $response = $this->makeRequest(
                'GET',
                $this->getComponentUrl('LiveStatistics/income&interval=' . $interval)
            );
        } catch (\Exception $exception) {
        }
        return $this->getResponse($response, true);
    }

    /**
     * @return mixed
     */
    public function getUnitInto()
    {
        try {
            $response = $this->makeRequest(
                'GET',
                $this->getComponentUrl('LiveStatistics/unitInfo')
            );
        } catch (\Exception $exception) {
            Bugsnag::notifyException($exception);
        }
        return $this->getResponse($response, true);
    }
    /**
     * @return mixed
     */
    public function getCleanedInfo($interval)
    {
        try {
            $response = $this->makeRequest(
                'GET',
                $this->getComponentUrl('LiveStatistics/cleanedInfo&interval=' . $interval)
            );
        } catch (\Exception $exception) {
            Bugsnag::notifyException($exception);
        }
        return $this->getResponse($response, true);
    }

    /**
     * TODO old method live statistics
     * @return mixed
     */
    public function packed($interval)
    {
        try {
            $response = $this->makeRequest('GET', $this->getComponentUrl('LiveStatistics/packed') . '&interval=' . $interval);
        } catch (\Exception $exception) {
        }
        return $this->getResponse($response, true);
    }

    /**
     *  TODO old method live statistics
     * @param string $interval
     * @return mixed
     */
    public function createdOrders(string $interval)
    {
        try {
            $response = $this->makeRequest(
                'GET',
                $this->getComponentUrl('LiveStatistics/createdOrders&interval=' . $interval)
            );
        } catch (\Exception $exception) {
        }
        return $this->getResponse($response, true);
    }

    /**
     * TODO old method live statistics
     * @param string $interval
     * @return mixed
     */
    public function deliveredOrders(string $interval)
    {
        try {
            $response = $this->makeRequest(
                'GET',
                $this->getComponentUrl('LiveStatistics/deliveredOrders&interval=' . $interval)
            );
        } catch (\Exception $exception) {
        }
        return $this->getResponse($response, true);
    }

    /**
     * TODO old method live statistics
     * @param string $interval
     * @return mixed
     */
    public function ordersChart(string $interval)
    {
        try {
            $response = $this->makeRequest(
                'GET',
                $this->getComponentUrl('LiveStatistics/ordersChart&interval=' . $interval)
            );
        } catch (\Exception $exception) {
        }
        return $this->getResponse($response, true);
    }

    /**
     * TODO old method live statistics
     * @param $interval
     * @return mixed
     */
    public function deliveriesChart($interval)
    {
        try {
            $response = $this->makeRequest(
                'GET',
                $this->getComponentUrl('LiveStatistics/deliveries&interval=' . $interval)
            );
        } catch (\Exception $exception) {
        }
        return $this->getResponse($response, true);
    }

    /**
     * TODO old method live statistics
     * @param $interval
     * @return mixed
     */
    public function getSellerStats($interval)
    {
        try {
            $response = $this->makeRequest(
                'GET',
                $this->getComponentUrl('LiveStatistics/sellers&interval=' . $interval)
            );
        } catch (\Exception $exception) {
        }
        return $this->getResponse($response, true);
    }

    /**
     * TODO old method live statistics
     * @param $interval
     * @return mixed
     */
    public function getSellersReport($interval)
    {
        try {
            $response = $this->makeRequest(
                'GET',
                $this->getComponentUrl(
                    'LiveStatistics/sellersReport&interval=' . $interval
                )
            );
        } catch (\Exception $exception) {
        }
        return $this->getResponse($response, true);
    }

    /**
     * @param $date
     * @return mixed
     */
    public function getSellersReportByDay($date)
    {
        try {
            $response = $this->makeRequest(
                'GET',
                $this->getComponentUrl(
                    'LiveStatistics/sellersReportByDay&date=' . $date
                )
            );
        } catch (\Exception $exception) {
        }
        return $this->getResponse($response, true);
    }

    /**
     * @param $date
     * @return mixed
     */
    public function getOrdersFromDateAndNotDelivered(string $date)
    {
        try {
            $response = $this->makeRequest(
                'GET',
                $this->getComponentUrl(
                    'LiveStatistics/ordersFromDateAndNotDelivered&date=' . $date
                )
            );
        } catch (\Exception $exception) {
            Bugsnag::notifyException($exception);
        }
        return $this->getResponse($response, true);
    }

    /**
     * @param $date
     * @return mixed
     */
    public function syncOrders(string $date, $ids)
    {
        $this->params['form_params']['date'] = $date;
        $this->params['form_params']['ids'] = $ids;
        try {
            $response = $this->makeRequest(
                'POST',
                $this->getComponentUrl(
                    'LiveStatistics/syncOrders'
                )
            );
        } catch (\Exception $exception) {
            Bugsnag::notifyException($exception);
        }
        return $this->getResponse($response, true);
    }
    /**
     * @param $date
     * @return mixed
     */
    public function syncOrdersByIds($ids)
    {
        $this->params['form_params']['ids'] = $ids;
        try {
            $response = $this->makeRequest(
                'POST',
                $this->getComponentUrl(
                    'LiveStatistics/syncOrdersByIds'
                )
            );
        } catch (\Exception $exception) {
            Bugsnag::notifyException($exception);
        }
        return $this->getResponse($response, true);
    }
    /**
     * @param string $token
     * @param string $search
     * @param $order_id
     * @return mixed
     * @throws ApiTokenExpired
     */
    public function getInventoryItems(string $token, string $search, $order_id = null)
    {
        if (!empty($search)) {
            $this->params['form_params']['ids'] = $search;
            $this->params['form_params']['order_id'] = $order_id;
        }

        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Inventory/items'), $token);
        } catch (\Exception $exception) {
            \Log::info('Inventory/items  ' . $exception->getMessage());
            throw new ApiTokenExpired($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    public function getInfoForProductPage(string $token, string $search, string $primaryId)
    {
        if (!empty($search)) {
            $this->params['form_params']['ids'] = $search;
            $this->params['form_params']['primary_id'] = $primaryId;
        }

        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Inventory/productPageInformation'), $token);
        } catch (\Exception $exception) {
            \Log::info('Inventory/productPageInformation  ' . $exception->getMessage());
            throw new ApiTokenExpired($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    /**
     * @return mixed
     */
    public function getInventoryParameters()
    {
        $response = $this->makeRequest('GET', $this->getComponentUrl('Inventory/parameters'));
        return $this->getResponse($response, true);
    }

    /**
     * @return mixed
     */
    public function getInventoryList()
    {
        $response = $this->makeRequest('GET', $this->getComponentUrl('Inventory/list'));
        return $this->getResponse($response, true);
    }

    public function getAttributesList()
    {
        $response = $this->makeRequest('GET', $this->getComponentUrl('Inventory/attributes'));
        return $this->getResponse($response, true);
    }

    /**
     * @param string $token
     * @param array  $parameters
     *
     * @return mixed
     * @throws ApiTokenExpired
     * @throws StatisticImpossibleToCountException
     */
    public function getStatistics(string $token, array $parameters = [])
    {
        $this->params['form_params']['date_from'] = $parameters['date_from'] ?? now()->subMonth()->format('Y-m-d');
        $this->params['form_params']['date_to'] = $parameters['date_to'] ?? now()->format('Y-m-d');

        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Statistics/get'), $token);
        } catch (\Exception $exception) {
            \Log::info('Inventory/items  ' . $exception->getMessage());
            if ($exception->getCode() === 500 && \Str::contains($exception->getMessage(), 'Impossible to count')) {
                throw new StatisticImpossibleToCountException($exception->getMessage(), $exception->getCode(), $exception);
            } else {
                throw new ApiTokenExpired($exception->getMessage(), $exception->getCode(), $exception);
            }
        }
        return $this->getResponse($response);
    }

    /**
     * @param string $token
     * @param int|null $objectId
     * @param string $dateFrom
     * @param string $dateTo
     * @param string $status
     * @return mixed
     * @throws ApiTokenExpired
     */
    public function getOrderList(
        string $token,
        int $objectId = null,
        string $dateFrom = '',
        string $dateTo = '',
        string $status = ''
    ) {
        if (!empty($dateFrom)) {
            $this->params['form_params']['date_from'] = $dateFrom;
        }
        if (!empty($dateTo)) {
            $this->params['form_params']['date_to'] = $dateTo;
        }
        if (!empty($status)) {
            $this->params['form_params']['status'] = $status;
        }
        if ($objectId) {
            $this->params['form_params']['object_id'] = $objectId;
        }

        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Order/list'), $token);
        } catch (\Exception $exception) {
            \Log::info('Order/list  ' . $exception->getMessage());
            throw new ApiTokenExpired($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    /**
     * @param string $token
     * @param CreateOrderDTO $orderDTO
     * @return mixed
     * @throws CreateOrderException
     */
    public function createOrder(string $token, CreateOrderDTO $orderDTO)
    {

        $this->params['form_params']['delivery_date'] = $orderDTO->getDeliveryDate();
        $this->params['form_params']['object_id'] = $orderDTO->getObjectId();
        $this->params['form_params']['contact_id'] = $orderDTO->getContactId();
        $this->params['form_params']['shipping_id'] = $orderDTO->getShippingId();
        $this->params['form_params']['address'] = $orderDTO->getAddress();
        $this->params['form_params']['zip'] = $orderDTO->getZip();
        $this->params['form_params']['city'] = $orderDTO->getCity();
        $this->params['form_params']['contact_name'] = $orderDTO->getContactName();
        $this->params['form_params']['contact_email'] = $orderDTO->getContactEmail();
        $this->params['form_params']['contact_phone'] = $orderDTO->getContactPhone();
        $this->params['form_params']['items'] = $orderDTO->getItems();
        $this->params['form_params']['secondary_name'] = $orderDTO->getSecondaryName();
        $this->params['form_params']['secondary_phone'] = $orderDTO->getSecondaryPhone();
        $this->params['form_params']['account_user_id'] = getCustomerId();
        $this->params['form_params']['shipping_time'] = $orderDTO->getShippingTime();
        $this->params['form_params']['note'] = $orderDTO->getNote();
        $this->params['form_params']['is_seller'] = Helper::isSeller();

        if (!empty($orderDTO->getMessage())) {
            $this->params['form_params']['message'] = $orderDTO->getMessage();
        }

        try {
            $total = 0;

            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Order/create'), $token);

            $total = 0;
            foreach (CartService::getCartInstance()->content() as $element) {
                $priceToCheck = $element->price;
                if (isset($element->options)) {
                    $priceToCheck = $priceToCheck - $priceToCheck / 100 * $element->options->discount;
                }
                $total += $priceToCheck * (int)$element->qty;
            }
            if (\App\Helpers\Helper::isBuyerUser()) {
                $contact = Contact::where('primary_id', '=', session('user')->id)->firstOrFail();
                $contact->update(['rest_budget' => ($contact->rest_budget - $total)]);
                session('user')->rest_budget = $contact->rest_budget;
            }
        } catch (\Exception $exception) {
            throw new CreateOrderException($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    /**
     * @param string $token
     * @param $name
     * @param $address
     * @param $postnummer
     * @param $ort
     * @param $customer_contact_id
     * @return mixed
     * @throws CreateOrderException
     */
    public function createObject(string $token, $name, $address, $postnummer, $ort, $customer_contact_id)
    {
        $this->params['form_params']['name'] = $name;
        $this->params['form_params']['address'] = $address;
        $this->params['form_params']['postnummer'] = $postnummer;
        $this->params['form_params']['ort'] = $ort;
        $this->params['form_params']['customer_contact_id'] = $customer_contact_id;

        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Object/create'), $token);
        } catch (RequestException $exception) {
            $message = null;
            if($exception->hasResponse()){
                $message = $exception->getResponse()->getBody();
            }
           throw new CreateOrderException($message?:$exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    /**
     * @param string $token
     * @param $name
     * @param $email
     * @param $phone
     * @return mixed
     * @throws CreateOrderException
     */
    public function createContact(string $token, $name, $email, $phone, $type, $hasAccount, $storeAdmin, $contactType)
    {
        $this->params['form_params']['name'] = $name;
        $this->params['form_params']['email'] = $email;
        $this->params['form_params']['phone'] = $phone;
        $this->params['form_params']['type'] = $type;
        $this->params['form_params']['has_account'] = $hasAccount;
        $this->params['form_params']['is_shop_admin'] = $storeAdmin;
        $this->params['form_params']['account_type'] = $contactType;

        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Contact/create'), $token);
        } catch (\Exception $exception) {
            throw new CustomerContactException($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }
    /**
     * @param string $token
     * @param $id
     * @param $name
     * @param $email
     * @param $phone
     * @param $type
     * @param $hasAccount
     * @param $storeAdmin
     * @return mixed
     * @throws CreateOrderException
     */
    public function editContact(string $token, $id, $name, $email, $phone, $type, $hasAccount, $storeAdmin, $contactType)
    {
        $this->params['form_params']['id'] = $id;
        $this->params['form_params']['name'] = $name;
        $this->params['form_params']['email'] = $email;
        $this->params['form_params']['phone'] = $phone;
        $this->params['form_params']['type'] = $type;
        $this->params['form_params']['has_account'] = $hasAccount;
        $this->params['form_params']['is_shop_admin'] = $storeAdmin;
        $this->params['form_params']['account_type'] = $contactType;

        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Contact/edit'), $token);
        } catch (\Exception $exception) {
            throw new CustomerContactException($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    /**
     * @param string $token
     * @param        $id
     * @param        $name
     * @param        $email
     * @param        $phone
     *
     * @return mixed
     * @throws CustomerContactException
     */
    public function updateContactInfo(string $token, $id, $name, $email, $phone)
    {
        $this->params['form_params']['id'] = $id;
        $this->params['form_params']['name'] = $name;
        $this->params['form_params']['email'] = $email;
        $this->params['form_params']['phone'] = $phone;

        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Contact/updateInfo'), $token);
        } catch (\Exception $exception) {
            throw new CustomerContactException($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    public function crmCreateContact(string $token, $customerId ,$name, $email, $phone, $type, $hasAccount, $isStoreAdmin, $accType)
    {
        $this->params['form_params']['name'] = $name;
        $this->params['form_params']['email'] = $email;
        $this->params['form_params']['phone'] = $phone;
        $this->params['form_params']['type'] = $type;
        $this->params['form_params']['hasAccount'] = $hasAccount;
        $this->params['form_params']['isStoreAdmin'] = $isStoreAdmin;
        $this->params['form_params']['customer_id'] = $customerId;
        $this->params['form_params']['accType'] = $accType;

        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('CRM/Contact/create'), $token);
        } catch (\Exception $exception) {
            throw new CreateOrderException($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    /**
     * @param string $token
     * @param $primaryId
     * @param $name
     * @param $email
     * @param $phone
     * @param $hasAccount
     * @param $isStoreAdmin
     * @param $isSendInvitation
     * @return mixed
     * @throws CreateOrderException
     */
    public function crmEditContact(string $token, $primaryId, $name, $email, $phone, $hasAccount, $isStoreAdmin, $isSendInvitation, $accType)
    {
        $this->params['form_params']['id'] = $primaryId;
        $this->params['form_params']['name'] = $name;
        $this->params['form_params']['email'] = $email;
        $this->params['form_params']['phone'] = $phone;
        $this->params['form_params']['hasAccount'] = $hasAccount;
        $this->params['form_params']['isStoreAdmin'] = $isStoreAdmin;
        $this->params['form_params']['isSendInvitation'] = $isSendInvitation;
        $this->params['form_params']['accType'] = $accType;


        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('CRM/Contact/edit'), $token);
        } catch (\Exception $exception) {
            throw new CreateOrderException($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    /**
     * @param string $token
     * @param $primaryId
     * @return mixed
     * @throws CreateOrderException
     */
    public function crmSendInviteContact(string $token, $primaryId)
    {
        $this->params['form_params']['id'] = $primaryId;

        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('CRM/Contact/sendInviteContact'), $token);
        } catch (\Exception $exception) {
            throw new CreateOrderException($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);

    }

    /**
     * @param string $token
     * @param $id
     * @return mixed
     * @throws RemoveContactException
     */
    public function removeContact(string $token, $id)
    {
        $this->params['form_params']['id'] = $id;
        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Contact/delete'), $token);
        } catch (\Exception $exception) {
            throw new RemoveContactException($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    /**
     * @param string $token
     * @param $objectId
     * @param $contactId
     * @return mixed
     * @throws RemoveContactException
     */
    public function changeContactInObject(string $token, $objectId, $contactId)
    {
        $this->params['form_params']['object_id'] = $objectId;
        $this->params['form_params']['contact_id'] = $contactId;
        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Object/changeContact'), $token);
        } catch (\Exception $exception) {
            throw new RemoveContactException($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    /**
     * @param string $token
     * @param $objectId
     * @param $contactId
     * @param $name
     * @param $address
     * @param $postnummer
     * @param $ort
     * @return mixed
     * @throws RemoveContactException
     */
    public function updateObjectInfo(string $token, $objectId, $contactId, $name, $address, $postnummer, $ort)
    {
        $this->params['form_params']['object_id'] = $objectId;
        $this->params['form_params']['contact_id'] = $contactId;
        $this->params['form_params']['name'] = $name;
        $this->params['form_params']['address'] = $address;
        $this->params['form_params']['postnummer'] = $postnummer;
        $this->params['form_params']['ort'] = $ort;
        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Object/update'), $token);
        } catch (\Exception $exception) {
            throw new RemoveContactException($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }
    /**
     * @param string $token
     * @param $objectId
     * @param $secondaryContacts
     * @return mixed
     * @throws RemoveContactException
     */
    public function changeSecondaryContactInObject(string $token, $objectId, $secondaryContacts)
    {
        $this->params['form_params']['object_id'] = $objectId;
        $this->params['form_params']['secondary_contacts'] = $secondaryContacts;
        try {
            $response = $this->makeAuthorizedRequest(
                'POST',
                $this->getComponentUrl('Object/changeSecondaryContact'),
                $token
            );
        } catch (\Exception $exception) {
            throw new RemoveContactException($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    /**
     * @param string $token
     * @param $id
     * @return mixed
     * @throws CreateOrderException
     */
    public function closeObject(string $token, $id)
    {
        $this->params['form_params']['id'] = $id;
        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Object/close'), $token);
        } catch (\Exception $exception) {
            throw new CreateOrderException($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    public function restoreObject(string $token, $id) {
        $this->params['form_params']['id'] = $id;
        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Object/restore'), $token);
        } catch (\Exception $exception) {
            throw new CreateOrderException($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    /**
     * @param string $token
     * @param $deliveryDate
     * @param $objectId
     * @param $contactId
     * @param $items
     * @param string $message
     * @return mixed
     * @throws CreateOrderException
     */
    public function returnOrder(string $token, ReturnOrderDTO $orderDTO)
    {
        $this->params['form_params']['delivery_date'] = $orderDTO->getDeliveryDate();
        $this->params['form_params']['object_id'] = $orderDTO->getObjectId();
        $this->params['form_params']['contact_id'] = $orderDTO->getContactId();
        $this->params['form_params']['shipping_id'] = $orderDTO->getShippingId();
        $this->params['form_params']['shipping_time'] = $orderDTO->getShippingTime();
        $this->params['form_params']['address'] = $orderDTO->getAddress();
        $this->params['form_params']['zip'] = $orderDTO->getZip();
        $this->params['form_params']['city'] = $orderDTO->getCity();
        $this->params['form_params']['contact_name'] = $orderDTO->getContactName();
        $this->params['form_params']['contact_email'] = $orderDTO->getContactEmail();
        $this->params['form_params']['contact_phone'] = $orderDTO->getContactPhone();
        $this->params['form_params']['secondary_name'] = $orderDTO->getSecondaryName();
        $this->params['form_params']['secondary_phone'] = $orderDTO->getSecondaryPhone();
        $this->params['form_params']['account_user_id'] = getCustomerId();
        $this->params['form_params']['items'] = $orderDTO->getItems();
        if (!empty($orderDTO->getMessage())) {
            $this->params['form_params']['message'] = $orderDTO->getMessage();
        }
        if (!empty($orderDTO->getNote())) {
            $this->params['form_params']['note'] = $orderDTO->getNote();
        }
        $this->params['form_params']['is_seller'] = Helper::isSeller();

        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Order/return'), $token);
        } catch (\Exception $exception) {
            throw new CreateOrderException($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    /**
     * @param string $token
     * @param int $id
     * @return mixed
     */
    public function getOrderInfo(string $token, int $id)
    {
        $this->params['form_params']['id'] = $id;
        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Order/info'), $token);
        } catch (\Exception $exception) {
            \Log::info('Order/info  ' . $exception->getMessage());
            abort(404);
        }
        $completedResponse = $this->getResponse($response);
        $completedResponse->items = $this->checkPresenseInBase($completedResponse->items);
        return $completedResponse;
    }

    /**
     * Is there such a product in the database
     * @param $items
     * @return mixed
     */
    private function checkPresenseInBase($items)
    {
        if (!empty($items)) {
            foreach ($items as $item) {
                if (isset($item->id)) {
                    if (Product::where('primary_id', $item->id)->exists()) {
                        $item->presense = true;
                    }
                }
            }
        }
        return $items;
    }

    /**
     * @param string $token
     * @param string $type
     * @return mixed
     * @throws ApiTokenExpired
     */
    public function getOrderShipping(string $token, string $type)
    {
        try {
            $response = $this->makeAuthorizedRequest('GET', $this->getComponentUrl('Order/shipping&type='.$type), $token);
        } catch (\Exception $exception) {
            throw new ApiTokenExpired($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }
    /**
     * @param string $token
     * @param int $id
     * @return mixed
     */
    public function cancelOrder(string $token, int $id)
    {
        $this->params['form_params']['id'] = $id;
        $this->params['form_params']['comment'] = 'avbryt från webshop';
        $this->params['form_params']['user'] = session('user');
        $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Order/cancel'), $token);
        return $this->getResponse($response);
    }

    /**
     * @param string $token
     * @return mixed
     * @throws ApiTokenExpired
     */
    public function getCustomerObjects(string $token, array $parameters = [])
    {
        $this->params['form_params']['search'] = $parameters['search'] ?? '';
        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Customer/objects'), $token);
        } catch (\Exception $exception) {
            \Log::info('Customer/objects  ' . $exception->getMessage());
            throw new ApiTokenExpired($exception->getMessage(), $exception->getCode(), $exception);
        }
        $response = $this->getResponse($response);
        return $this->sortByName($response);
    }

    public function getCustomerArchivedObjects(string $token, array $parameters = [])
    {
        $this->params['form_params']['search'] = $parameters['search'] ?? '';

        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Customer/archivedObjects'), $token);
        } catch (\Exception $exception) {
            \Log::info('Customer/archivedObjects  ' . $exception->getMessage());
            throw new ApiTokenExpired($exception->getMessage(), $exception->getCode(), $exception);
        }
        $response = $this->getResponse($response);
        return $this->sortByName($response);
    }

    /**
     * @param string $token
     * @return array
     */
    public function getCustomerFilteredObjects(string $token)
    {
        return array_filter($this->getCustomerObjects($token), function($listItem) {
            return $listItem->items > 0;
        });
    }

    /**
     * @param string $token
     * @param int $id
     * @param string $dateFrom
     * @param string $dateTo
     * @return mixed
     * @throws ApiTokenExpired
     */
    public function getObjectInfo(string $token, int $id, $dateFrom = '', $dateTo = '')
    {
        $this->params['form_params']['id'] = $id;
        if (!empty($dateFrom) && !empty($dateTo)) {
            $this->params['form_params']['date_from'] = $dateFrom;
            $this->params['form_params']['date_to'] = $dateTo;
        }

        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Object/info'), $token);
        } catch (\Exception $exception) {
            // TODO check response code
            \Log::info('Object/info  ' . $exception->getMessage());
            throw new ApiTokenExpired($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response, true);
    }

    /**
     * @param string $token
     * @param array $ids
     * @return mixed
     * @throws ApiTokenExpired
     */
    public function getObjectsInfo(string $token, array $ids)
    {
        $this->params['form_params']['ids'] = $ids;

        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('CRM/Object/objectsInfo'), $token);
        } catch (\Exception $exception) {
            // TODO check response code
            \Log::info('Object/info  ' . $exception->getMessage());
            throw new ApiTokenExpired($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response, true);
    }

    /**
     * @param string $token
     * @param int $id
     * @return mixed
     * @throws ApiTokenExpired
     */
    public function getRentedTools(string $token, int $id)
    {
        $this->params['form_params']['id'] = $id;
        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Object/rentedTools'), $token);
        } catch (\Exception $exception) {
            // TODO check response code
            \Log::info('Object/info  ' . $exception->getMessage());
            throw new ApiTokenExpired($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response, true);
    }

    /**
     * @param string $token
     * @param array $data
     * @return mixed
     * @throws ApiTokenExpired
     */
    public function moveRents(string $token, array $data)
    {
        $this->params['form_params']['data'] = $data;
        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Object/moveRents'), $token);
        } catch (\Exception $exception) {
            // TODO check response code
            \Log::info('Object/moveRents  ' . $exception->getMessage());
            throw new MoveRentsException($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response, true);
    }

    /**
     * @param string $token
     * @param array  $parameters
     *
     * @return mixed
     * @throws ApiTokenExpired
     */
    public function getCustomerContacts(string $token, array $parameters = [])
    {
        $this->params['form_params']['id'] = $parameters['id'] ?? '';
        $this->params['form_params']['name'] = $parameters['name'] ?? '';
        $this->params['form_params']['email'] = $parameters['email'] ?? '';
        $this->params['form_params']['phone'] = $parameters['phone'] ?? '';
        $this->params['form_params']['type'] = $parameters['type'] ?? [];
        $this->params['form_params']['role'] = $parameters['role'] ?? [];

        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Customer/contacts'), $token);
        } catch (\Exception $exception) {
            \Log::info('Customer/contacts  ' . $exception->getMessage());
            throw new ApiTokenExpired($exception->getMessage(), $exception->getCode(), $exception);
        }

        $response = $this->getResponse($response);
        return $this->sortByName($response);
    }

    /**
     * @param string $token
     * @return mixed
     * @throws ApiTokenExpired
     */
    public function getSellerCustomers(string $token)
    {
        try {
            $response = $this->makeAuthorizedRequest('GET', $this->getComponentUrl('Seller/customers'), $token);
        } catch (\Exception $exception) {
            \Log::info('Seller/customers  ' . $exception->getMessage());
            throw new ApiTokenExpired($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    /**
     * @param string $token
     * @param string $oldPassword
     * @param string $newPassword
     * @return mixed
     * @throws ChangePasswordException
     */
    public function changePassword(string $token, string $oldPassword, string $newPassword, bool $redirectAfterException = true)
    {
        $this->params['form_params'] = [
            'old' => $oldPassword,
            'new' => $newPassword
        ];
        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Auth/change_password'), $token);
        } catch (\Exception $exception) {
            throw new ChangePasswordException($exception->getMessage(), $exception->getCode(), $exception, $redirectAfterException);
        }
        return $this->getResponse($response);
    }


    /**
     * @param string $token
     * @param string $password
     * @return mixed
     * @throws ChangePasswordException
     */
    public function tokenChangePassword(string $token, string $password)
    {
        $this->params['form_params'] = [
            'token' => $token,
            'password' => $password
        ];
        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Auth/changePasswordByToken'), $token);
        } catch (\Exception $exception) {
            \Log::info('Auth/changePasswordByToken  ' . $exception->getMessage());
            throw new ChangePasswordException($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    /**
     * @param string $email
     * @return mixed
     */
    public function resetPassword(string $email)
    {
        $this->params['form_params'] = [
            'email' => $email
        ];
        try {
            $response = $this->makeRequest('POST', $this->getComponentUrl('Auth/reset'));
        } catch (\Exception $exception) {
            return [
              'error' => __('login.reset_email_not_found')
            ];
        }
        return $this->getResponse($response);
    }

    public function maybeGetFilteredListing(string $token, array $params = []) {
        $this->params['form_params'] = [
            'search' => $params['search'] ?? null,
            'date_from' => $params['dateFrom'] ?? null,
            'date_to' => $params['dateTo'] ?? null,
            'statuses_data' => $params['statusesData'] ?? [],
            'types_data' => $params['typesData'] ?? [],
            'limit' => $params['per_page'] ?? PaginationService::DEFAULT_PER_PAGE,
            'page' => $params['page'] ?? 1,
        ];

        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Economy/info'), $token);
        } catch (\Exception $exception) {
            \Log::info('Customer/objects  ' . $exception->getMessage());
            throw new ApiTokenExpired($exception->getMessage(), $exception->getCode(), $exception);
        }
        $response = $this->getResponse($response);
        return $response;
    }

    /**
     * @param string $token
     * @return mixed
     * @throws ApiTokenExpired
     */
    public function getUserInfo(string $token)
    {
        try {
            $response = $this->makeAuthorizedRequest('get', $this->getComponentUrl('Auth/info'), $token);
        } catch (\Exception $exception) {
            \Log::info('Auth/info  ' . $exception->getMessage());
            throw new ApiTokenExpired($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    /**
     * @param string $token
     * @param int    $contactId
     *
     * @return mixed
     * @throws ApiTokenExpired
     */
    public function getContactById(string $token, int $contactId)
    {
        $this->params['form_params'] = [
            'id' => $contactId,
        ];

        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Contact/getById'), $token);
        } catch (\Exception $exception) {
            \Log::info('Auth/info  ' . $exception->getMessage());
            throw new ApiTokenExpired($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    /**
     * @param string $login
     * @param string $password
     * @return mixed
     */
    public function login(string $login, string $password)
    {
        try {
            $response = $this->makeRequest('POST', $this->getComponentUrl('Auth/login'), [
                'login' => $login,
                'password' => $password
            ]);
        } catch (\Exception $exception) {
            return [
                'error' => __('login.failed')
            ];
        }
        return $this->getResponse($response);
    }

    /**
     * @param string $token
     * @return mixed
     * @throws LoginException
     */
    public function autoLogin(string $token)
    {
        try {
            $response = $this->makeRequest('POST', $this->getComponentUrl('Auth/autoLoginByToken'), [
                'verify_token' => $token,
            ]);

        } catch (\Exception $exception) {
            throw new LoginException($exception->getMessage(), $exception->getCode(), $exception);
        }

        return $this->getResponse($response);
    }

    public function createdAndUnclosedOrders($date) {
        try {
            $response = $this->makeRequest('GET', $this->getComponentUrl('LiveStatistics/createdAndUnclosedOrders') . '&date=' . $date, );
        } catch (\Exception $exception) {
            throw new ApiTokenExpired($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }


    public function getLastOrders(string $token)
    {
        try {
            $response = $this->makeRequest('GET', $this->getComponentUrl('LiveStatistics/lastOrders'));
        } catch (\Exception $exception) {
            throw new ApiTokenExpired($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    public function passThrough($comp, $encoded_data)
    {
        try {
            if(!$encoded_data) {
                $response = $this->makeRequest('GET', $this->getComponentUrl($comp));
            } else {
                $response = $this->makeRequest('POST', $this->getComponentUrl($comp), json_decode($encoded_data, true));
            }
        } catch (\Exception $exception) {
            throw new ApiTokenExpired($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }


    public function getHolidays()
    {
        try {
            $response = $this->makeRequest('GET', $this->getComponentUrl('Setting/holidays'));
        } catch (\Exception $exception) {
            throw new ApiTokenExpired($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }
    /**
     * @return mixed
     */
    public function getCategories()
    {
        $response = $this->makeRequest('GET', $this->getComponentUrl('Inventory/categories'));
        return $this->getResponse($response, true);
    }

    /**
     * @param string $token
     * @return mixed
     * @throws ApiTokenExpired
     */
    public function logout(string $token)
    {
        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Auth/logout'), $token);
        } catch (\Exception $exception) {
            throw new ApiTokenExpired($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    public function getComponentUrl(string $comp)
    {
        return $this->getBaseUrl() . '?comp=' . $comp;
    }

    public function getBaseUrl()
    {
        return config('api-service.url.base-url');
    }

    public function makeRequest(string $method, string $url, array $formParams = [])
    {
        if (!empty($formParams)) {
            $this->params['form_params'] = $formParams;
        }

        return $this->request($method, $url, $this->params);
    }

    public function makeAuthorizedRequest(string $method, string $url, string $token, array $formParams = [], int $customer_passed_id = 0)
    {
        $this->params['headers']['bel-client-auth'] = $token;

        if ($customerId = session('customer_id', false)) {
            $this->params['headers']['bel-customer-id'] = $customerId;
        }
        if ((empty($customerId) || $customerId == -1) && !empty($customer_passed_id)) {
            $this->params['headers']['bel-customer-id'] = $customer_passed_id;
        }


        return $this->request($method, $url, $this->params);
    }

    private function request(string $method, string $url, array $params = [])
    {
        return $this->client->request($method, $url, $params);
    }

    /**
     * @param ResponseInterface $response
     * @param bool $assoc
     * @return mixed
     */
    private function getResponse(ResponseInterface $response, $assoc = false)
    {
        return json_decode($response->getBody()->getContents(), $assoc);
    }

    private function sortByName($response)
    {
        if (empty($response)) {
            return [];
        }

        usort($response, function ($x, $y) {
            return strcasecmp($x->name, $y->name);
        });
        return $response;
    }

    /**
     * @param string $token
     * @param array $ids
     * @return mixed
     * @throws ApiTokenExpired
     */
    public function getItemsData(string $token, array $ids)
    {
        if(empty($ids)) {
            return [];
        }

        $this->params['form_params']['ids'] = $ids;

        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Inventory/getSnumItems'), $token);
        } catch (\Exception $exception) {
            \Log::info('Inventory/getSnumItems  ' . $exception->getMessage());
            throw new ApiTokenExpired($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }

    /**
     * @param array $data
     * @return array|mixed
     * @throws ApiTokenExpired
     */
    public function sendPoliceReport(array $data)
    {
        if (empty($data)) {
            return [];
        }

        if($data['files'] !== null) {
            $files = json_decode($data['files']);
            $this->params['form_params']['images'] = json_decode(json_encode($files->image) , true);
        }

        $products = json_decode($data['product_list']);

        $this->params['form_params']['loans'] = $products->loans ?? [];
        $this->params['form_params']['tools'] = $products->tools ?? [];
        $this->params['form_params']['customs'] = $products->customs ?? [];
        $this->params['form_params']['object_id'] = $data['object_id'];
        $this->params['form_params']['user_id'] = $data['user_id'];
        $this->params['form_params']['subject'] = $data['subject'];
        $this->params['form_params']['what_happened'] = $data['what_happened'];
        $this->params['form_params']['traces_of_crime'] = $data['traces_of_crime'] ?? '';
        $this->params['form_params']['description_of_the_offender'] = $data['description_of_the_offender'] ?? '';
        $this->params['form_params']['date_from'] = $data['date_from'];
        $this->params['form_params']['witnesses_text_area'] = $data['witnesses_text_area'] ?? '';
        $this->params['form_params']['important_information_text_area'] = $data['important_information_text_area'] ?? '';
        $this->params['form_params']['type_of_lock'] = $data['type_of_lock'] ?? '';
        $this->params['form_params']['date_now'] = $data['date_now'];
        $this->params['form_params']['district'] = $data['district'] ?? '';
        $this->params['form_params']['place_camera'] = $data['place_camera'];
        $this->params['form_params']['witnesses'] = $data['witnesses'];
        $this->params['form_params']['important_information'] = $data['important_information'];
        $this->params['form_params']['first_name'] = $data['first_name'] ?? '';
        $this->params['form_params']['last_name'] = $data['last_name'] ?? '';
        $this->params['form_params']['user_email'] = $data['user_email'] ?? '';
        $this->params['form_params']['user_phone'] = $data['user_phone'] ?? '';
        $this->params['form_params']['user_personal_number'] = $data['user_personal_number'] ?? '';
        $this->params['form_params']['cause'] = $data['cause'] ?? '';
        $this->params['form_params']['affected_by_the_burglary'] = $data['affected_by_the_burglary'];
        $this->params['form_params']['affected_by_the_burglary_text_area'] = $data['affected_by_the_burglary_text_area'] ?? '';

        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('PoliceReport/report'), session('token'));
        } catch (\Exception $exception) {
            \Log::info('PoliceReport/report  ' . $exception->getMessage());
            throw new ApiTokenExpired($exception->getMessage(), $exception->getCode(), $exception);
        }

        return $this->getResponse($response);
	}

    /**
     * @param array $data
     * @return mixed
     * @throws ApiTokenExpired
     */
	public function checkDate(array $data)
    {
        if (empty($data)) {
            return [];
        }

        $products = json_decode($data['product_list']);

        $this->params['form_params']['loans'] = $products->loans ?? [];
        $this->params['form_params']['tools'] = $products->tools ?? [];
        $this->params['form_params']['date_from'] = $data['date_from'];
        $this->params['form_params']['object_id'] = $data['object_id'];

        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Inventory/checkToolDateBeforeReturn'), session('token'));
        } catch (\Exception $exception) {
            \Log::info('Inventory/checkToolDateBeforeReturn' . $exception->getMessage());
            throw new ApiTokenExpired($exception->getMessage(), $exception->getCode(), $exception);
        }

        return $this->getResponse($response);
    }


    /**
     * @return mixed
     */
    public function getRelationProducts()
    {
        $response = $this->makeRequest('GET', $this->getComponentUrl('Inventory/relationProducts'));
        return $this->getResponse($response, true);

    }

    /**
     * @return mixed
     */
    public function sendProductIdWithoutAuth($data)
    {
        $this->params['form_params']['phone'] = $data['phone'];
        $this->params['form_params']['product_type'] = $data['product_type'];
        $this->params['form_params']['product_id'] = $data['product_id'];
        $this->params['form_params']['product_vendor_code'] = $data['product_vendor_code'];

        $response = $this->makeRequest('POST', $this->getComponentUrl('ActionsWithoutAuth/sendProductIdWithoutAuth'));
        return $this->getResponse($response, true);
    }

    public function getDrivers(): Collection
    {
        $response = $this->makeRequest('GET', $this->getComponentUrl('Driver/drivers'));

        return collect($this->getResponse($response, true))->map(function ($item) {
            return DriverDTO::createFromApiResponse($item);
        });
    }

    public function getReadyForDriverOrders(): Collection
    {
        $response = $this->makeRequest('GET', $this->getComponentUrl('Driver/readyOrders'));

        return collect($this->getResponse($response, true))->map(function ($item) {
            return DriverOrderDTO::createFromApiResponse($item);
        });
    }

    public function assignOrderToDriver(AssignOrderToDriverDTO $dto)
    {
        $response = $this->makeRequest('POST', $this->getComponentUrl('Driver/assignDriver'), [
            'order_id' => $dto->getOrderId(),
            'driver_id' => $dto->getDriverId(),
            'shipping_order' => $dto->getShippingOrder(),
        ]);

        return $this->getResponse($response, true);
    }

    public function bulkAssignOrdersToDriver(Collection $dtoCollection)
    {
        $orders = array_map(function($item) {
            return $item->toArray();
        }, $dtoCollection->all());

        $response = $this->makeRequest('POST', $this->getComponentUrl('Driver/bulkAssignDriver'), [
            'orders' => $orders,
        ]);

        return $this->getResponse($response, true);
    }

    public function getGroupedOrdersWithDrivers(): array
    {
        $allOrders = $this->getReadyForDriverOrders();

        $groupedOrders = $allOrders->groupBy(function (DriverOrderDTO $item) {
            return $item->getDriverAssignId();
        });

        $drivers = $this->getDrivers()
            ->sortBy(function (DriverDTO  $driver) {
                return mb_strtolower($driver->getName());
            })
            ->map(function (DriverDTO $driver) use ($groupedOrders) {
                if (isset($groupedOrders[$driver->getId()])) {
                    $driver->setOrders($groupedOrders[$driver->getId()]);
                }

                return $driver;
        });

        return [
            'drivers' => $drivers,
            'not_assigned' => $groupedOrders[null] ?? collect(),
            'all_orders' => $allOrders,
        ];
    }

    /**
     * @param array $contact_ids
     * @return mixed
     * @throws ApiTokenExpired
     */
    public function getObjectsByContacts(array $contact_ids, $customer_id = 0)
    {
        if (empty($contact_ids)) {
            return [];
        }
        $this->params['form_params']['contact_ids'] = $contact_ids;
        try {
            $response = $this->makeAuthorizedRequest('POST', $this->getComponentUrl('Contact/objectsByContacts'), session('token'), [], $customer_id);
        } catch (\Exception $exception) {
            \Log::info('Contact/objectsByContacts' . $exception->getMessage());
            error_log(print_r($exception->getMessage(), true));
            throw new ApiTokenExpired($exception->getMessage(), $exception->getCode(), $exception);
        }
        return $this->getResponse($response);
    }
}
