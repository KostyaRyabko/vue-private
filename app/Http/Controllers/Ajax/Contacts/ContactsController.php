<?php

namespace App\Http\Controllers\Ajax\Contacts;

use App\Exceptions\ApiService\ApiTokenExpired;
use App\Exceptions\ApiService\CreateOrderException;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\CreateContactAsyncRequest;
use App\Http\Requests\EditContactRequest;
use App\Models\CRM\Contact;
use App\Models\Traits\UserLogTrait;
use App\Services\Core\PaginationService;
use App\Services\CustomerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContactsController extends Controller
{
    use UserLogTrait;

    /**
     * @var CustomerService
     */
    private $customerService;
    /**
     * @var PaginationService
     */
    private $pagination;

    public function __construct(CustomerService $customerService, PaginationService $pagination)
    {
        $this->customerService = $customerService;
        $this->pagination = $pagination;
    }

    /**
     * @param Request $request
     *
     * @return array
     * @throws ApiTokenExpired
     */
    public function index(Request $request): array
    {
        $parameters = $request->all();
        $contacts = $this->customerService->getContactsWithObjects($parameters);

        return [
            'contacts' => $this->pagination->paginate($contacts, $parameters),
            'titles' => Contact::listTitles(),
            'roles' => Contact::listUserRoles(),
            'isShopAdmin' => Helper::isShopAdmin(),
        ];
    }

    /**
     * @param CreateContactAsyncRequest $request
     *
     * @return JsonResponse
     */
    public function createContact(CreateContactAsyncRequest $request): JsonResponse
    {
        $contact = $this->customerService->createContact(
            $request->post('name'),
            $request->post('email'),
            $request->post('phone_number'),
            $request->post('type'),
            $request->post('has_account'),
            $request->post('is_shop_admin'),
            $request->post('account_type')
        );

        return response()->json($contact);
    }

    /**
     * @param EditContactRequest $request
     *
     * @return JsonResponse
     * @throws CreateOrderException
     */
    public function editContact(EditContactRequest $request): JsonResponse
    {
        $contact = $this->customerService->editContact(
            $request->post('primary_id'),
            $request->post('name'),
            $request->post('email'),
            $request->post('phone_number'),
            $request->post('type'),
            $request->post('has_account'),
            $request->post('is_shop_admin'),
            $request->post('account_type')
        );

        return response()->json($contact);
    }

    /**
     * @param int $primaryId
     *
     * @return JsonResponse
     */
    public function removeContact(int $primaryId): JsonResponse
    {
        $this->customerService->removeContact($primaryId);

        return response()->json('Contact was successfully deleted.');
    }
}
