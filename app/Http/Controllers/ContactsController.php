<?php

namespace App\Http\Controllers;

use App\Exceptions\ApiService\ApiTokenExpired;
use App\Exceptions\ApiService\CreateOrderException;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\CreateContactRequest;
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

    public function index()
    {
        return view('contacts.index');
    }
}
