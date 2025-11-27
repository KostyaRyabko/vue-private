<?php
declare(strict_types=1);

namespace App\Http\Controllers\CRM;

use App\Exceptions\ApiService\CreateOrderException;
use App\Http\Resources\TodoResource;
use App\Models\CRM\CrmCustomer;
use App\Models\CRM\Folder;
use App\Models\CRM\ToDoType;
use App\Models\CRM\CrmTodo;
use App\Models\DiscountGroup;
use App\Services\ApiService;
use CurrentSeller;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\CRM\MoveCompanyInCustomerRequest;
use App\Models\CRM\CallListCompany;
use App\Models\CRM\Company;
use App\Models\CRM\Contact;
use App\Models\CRM\CrmComments;
use App\Models\CRM\CrmFiles;
use App\Models\CRM\CrmUserCallLists;
use App\Models\CRM\CrmUserCompanies;
use App\Models\CRM\Status;
use App\Models\CRM\UserLoggingActions;
use App\Models\User;
use App\Models\CRM\CompanyTagsRelation;
use App\Models\CRM\CompanyTags;
use App\Services\CRM\CompanyTagsService;
use Exception;
use GuzzleHttp\Promise\Create;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\Traits\UploadTrait;
use App\Models\Traits\UserLogTrait;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Validator;

/**
 * CrmCompany
 */
class CrmCompany extends Controller
{
    use UploadTrait, UserLogTrait;

    /**
     * @var array
     */
    private $viewData;

    private $companyTagsService;

    private $apiService;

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

    public function __construct(CompanyTagsService $companyTagsService, ApiService $apiService)
    {
        $this->companyTagsService = $companyTagsService;
        $this->apiService = $apiService;
    }

    /**
     * @return Application|Factory|View|JsonResponse
     */
    public function inProgressCompany(Request $request)
    {
        if ($request->ajax()) {
            $companies = Company::where('in_progress', CallListController::IN_PROGRESS_COMPANY)->paginate(50);

            $status_list = Status::whereNull('trash')->get()->toArray();

            return response()->json([
                'companies' => $this->reformateCompany($companies),
                'types' => ToDoType::all(),
                'status_list' => $status_list,
                'pagination' => (string)$companies->links("pagination::bootstrap-4"),
                201
            ]);
        } else {
            $this->viewData['companies'] = Company::where('in_progress', CallListController::IN_PROGRESS_COMPANY)
                ->paginate(50);
            $this->viewData['statusList'] = Status::whereNull('trash')->get();
            $this->viewData['types'] = ToDoType::all();
            //TODO move in main controller
            if (Helper::isSuperAdmin()) {
                $this->viewData['sellers'] = User::where('roles', 'like', '%seller%')
                    ->whereNull('deleted_at')
                    ->get();
            } else {
                $this->viewData['sellers'] = User::where('roles', 'like', '%seller%')
                    ->where('is_superadmin', 0)
                    ->whereNull('deleted_at')
                    ->get();
            }
            return view('crm.company.in_progress', $this->viewData);
        }
    }

    /**
     * @return Application|Factory|View|JsonResponse
     */
    public function inCustomerCompany(Request $request)
    {
        if ($request->ajax()) {
            $companies = Company::where('in_customer', CallListController::IN_CUSTOMER_COMPANY)->paginate(50);

            $status_list = Status::whereNull('trash')->get()->toArray();

            return response()->json([
                'companies' => $this->reformateCompany($companies),
                'status_list' => $status_list,
                'pagination' => (string)$companies->links("pagination::bootstrap-4"),
                201
            ]);
        } else {

            $this->viewData['companies'] = Company::where('in_customer', CallListController::IN_CUSTOMER_COMPANY)
                ->paginate(50);

            $this->viewData['statusList'] = Status::whereNull('trash')->get();
            $this->viewData['types'] = ToDoType::all();
            //TODO move in main controller
            if (Helper::isSuperAdmin()) {
                $this->viewData['sellers'] = User::where('roles', 'like', '%seller%')
                    ->whereNull('deleted_at')
                    ->get();
            } else {
                $this->viewData['sellers'] = User::where('roles', 'like', '%seller%')
                    ->where('is_superadmin', 0)
                    ->whereNull('deleted_at')
                    ->get();
            }
            return view('crm.company.in_customer', $this->viewData);
        }

    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function changeCompanyStatus(Request $request): JsonResponse
    {
        $changeStatusToKund = $request->changeStatusToKund;
        if ($changeStatusToKund) {

            $issetCustomer = CrmCustomer::where('company_id', intval($request->id))->first();
            if (empty($issetCustomer)) {
                return response()->json([
                    'redirect' => route(locale() . '.customer-info', $request->id)
                ]);
            }
            $getProgressStatus = Status::where('status_in_customer', 1)->first();

            Company::where('id', $request->id)->update([
                'custom_status_id' => $getProgressStatus->id,
                'in_progress' => CallListController::MOVE_TO_BACK_DEFAULT,
                'in_customer' => CallListController::IN_CUSTOMER_COMPANY
            ]);
            $attachedSellers = CrmUserCompanies::where('company_id', $request->id)->where('is_primary', 1)->first();

            if ($attachedSellers === null) {
                CrmUserCompanies::updateOrCreate([
                    'user_id' => CurrentSeller::user()->id,
                    'company_id' => $request->id,
                    'is_primary' => 1
                ]);

                $this->userLog([
                    'id' => $request->id,
                    'seller_name' => '-'
                ],
                    ['seller_name' => CurrentSeller::user()->name],
                    'company',
                    CurrentSeller::user()->name,
                    CallListController::ACTION_UPDATE,
                    CallListController::CHANGE_PRIMARY_SELLER,
                    'change');
            } else {
                CrmUserCompanies::updateOrCreate([
                    'user_id' => CurrentSeller::user()->id,
                    'company_id' => $request->id,
                ]);
            }

            $this->userLog(['id' => $request->id],
                ['comment' => $getProgressStatus->name],
                'company', CurrentSeller::user()->name,
                CallListController::ACTION_CREATE,
                CallListController::ADD_NEW_COMMENT,
                'comment');

            return response()->json([
                'success' => 'ok',
                'status' => $getProgressStatus
            ]);
        } else {
            //TODO отрефакторить
            $status = Status::find($request->status_id);
            $company = Company::find($request->id);
            $comment = CrmComments::create([
                'comment' => $request->comment_status,
                'entity' => 'company',
                'user_name' => CurrentSeller::user()->name,
                'status_name' => $status ? $status->name : CallListController::STATUS_NEW
            ]);
            $company->comments()->attach($comment->id);
            if ($status !== null) {

                $original = [
                    'id' => $request->id,
                    'status_name' => $company->status->name ?? '-'
                ];

                if ($status->id !== $company->custom_status_id) {
                    $this->userLog($original,
                        ['status_name' => $status ? $status->name : '-'],
                        'company', CurrentSeller::user()->name,
                        CallListController::ACTION_UPDATE,
                        CallListController::UPDATE_STATUS, 'status');
                }

                if ($request->comment_status !== null) {
                    $this->userLog(['id' => $request->id],
                        ['comment' => $request->comment_status],
                        'company', CurrentSeller::user()->name,
                        CallListController::ACTION_CREATE,
                        CallListController::ADD_NEW_COMMENT,
                        'comment');
                }

                $idStatusInProgress = Status::find(['status_in_progress', '=', 1])->first();
                $idStatusInCustomer = Status::find(['status_in_customer', '=', 1])->first();

                if (intval($request->status_id) === $idStatusInProgress->id || intval($request->status_id) === $idStatusInCustomer->id) {
                    $data = [
                        'custom_status_id' => intval($request->status_id),
                        'in_progress' => (intval($request->status_id) === $idStatusInProgress->id) ? 1 : 0,
                        'in_customer' => (intval($request->status_id) === $idStatusInCustomer->id) ? 1 : 0
                    ];
                } else {
                    $data = [
                        'custom_status_id' => intval($request->status_id),
                    ];
                }

                Company::where('id', intval($request->id))->update($data);

                $status = Status::find($request->status_id);


                return response()->json([
                    'success' => 'ok',
                    'status_name' => $status->name,
                    'status_color' => $status->color
                ]);
            }

            return response()->json([
                'success' => 'ok',
                'status_name' => CallListController::STATUS_NEW,
                'status_color' => ''
            ]);
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function moveToInProgressCompany(Request $request): JsonResponse
    {
        $getProgressStatus = Status::where('status_in_progress', 1)->first();

        Company::where('id', $request->id)->update([
            'custom_status_id' => $getProgressStatus->id,
            'in_progress' => CallListController::IN_PROGRESS_COMPANY,
            'in_customer' => CallListController::MOVE_TO_BACK_DEFAULT
        ]);
        $attachedSellers = CrmUserCompanies::where('company_id', $request->id)->where('is_primary', 1)->first();

        if ($attachedSellers === null) {
            CrmUserCompanies::updateOrCreate([
                'user_id' => CurrentSeller::user()->id,
                'company_id' => $request->id,
                'is_primary' => 1
            ]);

            $this->userLog([
                'id' => $request->id,
                'seller_name' => '-'
            ],
                ['seller_name' => CurrentSeller::user()->name],
                'company',
                CurrentSeller::user()->name,
                CallListController::ACTION_UPDATE,
                CallListController::CHANGE_PRIMARY_SELLER,
                'change');
        } else {
            CrmUserCompanies::updateOrCreate([
                'user_id' => CurrentSeller::user()->id,
                'company_id' => $request->id,
            ]);
        }

        $this->userLog(['id' => $request->id],
            ['comment' => $getProgressStatus->name],
            'company', CurrentSeller::user()->name,
            CallListController::ACTION_CREATE,
            CallListController::ADD_NEW_COMMENT,
            'comment');

        return response()->json([
            'success' => 'ok',
            'status' => $getProgressStatus
        ]);
    }

    public function insertTagsList(Company $company, Request $request) {
        $request->validate([
            'tags' => 'required',
        ]);

        $tagsList = $this->companyTagsService->create($company, $request->tags);
        $tagsResponse = [];

        foreach ($tagsList as $tag) {
            $tagsResponse[] = [
                'id' => $tag->id,
                'name' => $tag->tag_name
            ];
        }

        return response()->json([
            'success' => 'ok',
            'added_tags' => $tagsResponse
        ]);
    }

    public function deleteTagsRelation(Company $company, CompanyTags $tag) {
        $this->companyTagsService->delete($company, $tag);

        return response()->json([
            'success' => 'ok'
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws Exception
     */
    public function returnBackToCallList(Request $request): JsonResponse
    {
        $company = Company::where('id', $request->id);

        $comment = CrmComments::create([
            'comment' => '-',
            'entity' => 'company',
            'user_name' => CurrentSeller::user()->name,
            'status_name' => CallListController::STATUS_NEW
        ]);

        $company->update([
            'in_progress' => CallListController::MOVE_TO_BACK_DEFAULT,
            'in_customer' => CallListController::MOVE_TO_BACK_DEFAULT,
            'custom_status_id' => null
        ]);

        $company = $company->first();
        $company->comments()->attach($comment->id);

        $sellers = CrmUserCompanies::where('company_id', $request->id);

        foreach ($sellers->get() as $seller) {
            $sellerName = User::where('id', $seller->user_id)->first();
            $this->userLog(['id' => $request->id], ['seller_name' => $sellerName->name], 'company', CurrentSeller::user()->name, CallListController::ACTION_REMOVE, CallListController::DETACH_SELLER_FROM_COMPANY, 'assign');
        }

        $sellers->delete();

        $this->userLog(['id' => $request->id],
            ['comment' => CallListController::STATUS_NEW],
            'company', CurrentSeller::user()->name,
            CallListController::ACTION_CREATE,
            CallListController::ADD_NEW_COMMENT,
            'comment');

        return response()->json([
            'success' => 'ok'
        ]);
    }


    /**
     * @param MoveCompanyInCustomerRequest $request
     * @return Application|RedirectResponse|Redirector
     * @throws CreateOrderException
     */
    public function moveToInCustomerCompany(MoveCompanyInCustomerRequest $request)
    {
        $getCustomerStatus = Status::where('status_in_customer', 1)->first();
        // TODO отрефакторить
        $company = Company::findOrFail($request->id);

        $company->name = $request->name;
        $company->phone = $request->phone;
        $company->email = $request->email;
        $company->org_number = $request->org_number;
        $company->utd_adress = $request->utd_adress;
        $company->postnr_utd_adress = $request->postnr_utd_adress;
        $company->postort_utd_adress = $request->postort_utd_adress;
        $company->fakturamail = $request->fakturamail;
        $company->in_progress = CallListController::MOVE_TO_BACK_DEFAULT;
        $company->in_customer = CallListController::IN_CUSTOMER_COMPANY;
        $company->vat_number = $request->vat_number;
        $company->comment = $request->comment;
        $company->custom_status_id = $getCustomerStatus->id;
        $company->save();
        $customer = CrmCustomer::updateOrCreate(['company_id' => $company->id], [
            'name' => $company->name,
            'orgnumber' => $company->org_number,
            'vat' => $company->vat_number ?? '',
            'invoice_email' => $company->fakturamail,
            'address' => $company->utd_adress,
            'zip' => $company->postnr_utd_adress,
            'city' => $company->postort_utd_adress,
            'email' => $company->email,
            'primary_contact' => $company->sellers->first()->name ?? '',
            'comment' => $request->comment
        ]);

        //TODO прописать константы
        $customerData = [
            'customer' => [
                'name' => $company->name,
                'email' => $company->email,
                'orgnumber' => $company->org_number,
                'vat' => $company->vat_number ?? '',
                'address' => $company->utd_adress,
                'zip' => $company->postnr_utd_adress,
                'city' => $company->postort_utd_adress,
                'invoice_email' => $company->fakturamail,
                'note' => $company->comment ?? '',
                'discount' => 10,
                'credit_wished' => 100000,
                'credit_max' => 100000,
                'auto_invoice' => 2,
                'primary_contact' => 'Jonas Magnusson',
                'extra_invoice_email' => 0,
                'insurance' => 2,
            ],
            'contacts' => []
        ];

        if ($request->has('contact')) {
            foreach ($request->contact as $contact) {
                $contactModel = Contact::find($contact['id']);
                if ($contactModel) {
                    $contactModel->name = $contact['name'];
                    $contactModel->email = $contact['email'];
                    $contactModel->phone_number = $contact['phone_number'];
                    $contactModel->save();
                    $customerData['contacts'][] = $contactModel->toArray();
                }
            }
        }

        /**
         * @var User $seller
         */
        foreach ($company->sellers as $seller) {
            $customerData['sellers'][] = [
                'id' => $seller->primary_id,
                'is_primary' => $seller->pivot->is_primary
            ];
        }
        $apiService = resolve(ApiService::class);

        $d = $apiService->createCustomer($customerData, session('token'));

        $customer->primary_id = $d->id;
        $customer->save();

        foreach ($d->contacts as $c) {
            Contact::whereEmail($c->email)->update(['primary_id' => $c->id]);
        }

        $this->userLog(['id' => $request->id],
            ['comment' => $getCustomerStatus->name],
            'company', CurrentSeller::user()->name,
            CallListController::ACTION_CREATE,
            CallListController::ADD_NEW_COMMENT,
            'comment');

        session()->flash('success', 'Uppdatering lyckades');
        return redirect(route(locale() . '.get-company-id', $company->id));
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getCompanyDataById(Request $request): JsonResponse
    {
        return response()->json(Company::with(['files' => function ($q) {
                return $q->take(3);
            }, 'contacts' => function ($q) {
                return $q->with(['todos'])->take(3);
            }, 'sellers'
            ])->where('id', $request->id)->first()->toArray() + ['current_user' => CurrentSeller::user()->id]);
    }

    /**
     * @param Request $request
     * @return Application|Factory|View|JsonResponse
     */
    public function getCompanyContactsById($id)
    {
        $company = Company::with(['contacts'])->where('id', $id)->first();

        $user = CurrentSeller::user();
        $isAssigned = $this->isAssigned($user, $company);
        $contactIds = [];
        foreach ($company->contacts as $contact) {
            $contactIds[] = $contact->primary_id;
        }
        $objectsByContacts = $this->apiService->getObjectsByContacts($contactIds, $company->customer->primary_id);

        $customerPrimary = 0;
        if (!empty($company->customer->primary_id)) {
            $customerPrimary = $company->customer->primary_id;
        }
//        var_dump(session());
        return view('crm.company.contacts', [
            'company' => $company,
            'isCustomer' => !empty($company->customer->primary_id),
            'isAssigned' => $isAssigned,
            'objectsByContacts' => $objectsByContacts,
            'customerPrimary' => $customerPrimary,
            'companyId' => session()->get('user')->customer_id ?? false
        ]);
    }


    /**
     * @param Request $request
     * @return Application|Factory|View|JsonResponse
     */
    public function createCompany()
    {

        return view('crm.company.create', [
            'discountGroups'=>DiscountGroup::all()
        ]);
    }


    public function createCompanyConfirm(Request $request)
    {

        $validator = Validator::make(request()->all(), [
            'name' => 'required|max:255',
            'org_number' => 'required',
        ]);

        $user = CurrentSeller::user();
        $orgNumber = $request->get('org_number');
        $validator->after(function ($validator) use (&$orgNumber, $request) {
            if ($orgNumber) {
                $orgNumber = str_replace('-', '', $orgNumber);
                if (strlen($orgNumber) != 10 || !is_numeric($orgNumber)) {
                    $validator->errors()->add('org_number', 'Org nummer ska inneha 10 siffror: XXXXXX-ZZZZ eller XXXXXXZZZZ');
                } else {
                    $orgNumber = substr_replace($orgNumber, '-', -4, 0);
                    $existingCompany = Company::where('org_number', $orgNumber)->first();
                    if ($existingCompany) {
                        $validator->errors()->add('org_number', 'Företaget "' . $existingCompany->name . '" med org. nummer "' . $orgNumber . '" finns redan');
                    }
                }
            }

            if ($request->get('create_as_customer')) {
                if (!$request->get('primary_contact_name')) {
                    $validator->errors()->add('org_number', 'Ange primära kontaktens namn');
                }

                if (!$request->get('primary_contact_email')) {
                    $validator->errors()->add('org_number', 'Ange primära kontaktens e-post');
                }
            }

        });

        $validator->validate();

        $company = Company::create([
            'name' => $request->get('name'),
            'status_id' => 1,
            'custom_status_id' => 1,
            'in_progress' => CallListController::IN_PROGRESS_COMPANY,
            'org_number' => $orgNumber,
            'email' => $request->get('email'),
            'fakturamail' => $request->get('fakturamail'),
            'vat_number' => $request->get('vat_number'),
            'utd_adress' => $request->get('utd_adress'),
            'discount_group_id' => $request->get('discount_group_id'),
            'postort_utd_adress' => $request->get('postort_utd_adress'),
        ]);

        CrmUserCompanies::updateOrCreate([
            'user_id' => CurrentSeller::user()->id,
            'company_id' => $company->id,
            'is_primary' => 1
        ]);

        $contact = null;
        if ($request->get('primary_contact_name')) {
            $contact = Contact::create([
                'company_id' => $company->id,
                'name' => $request->get('primary_contact_name'),
                'phone_number' => $request->get('primary_contact_phone') ?? '',
                'email' => $request->get('primary_contact_email') ?? '',
                'type' => Contact::TYPE_PRIMARY,
                'has_account' => 1,
                'store_admin' => 1
            ]);
        }

        //  Create::

        if ($request->get('create_as_customer')) {

            $customer = CrmCustomer::updateOrCreate(['company_id' => $company->id], [
                'name' => $company->name,
                'orgnumber' => $company->org_number,
                'vat' => $company->vat_number ?? '',
                'invoice_email' => $company->fakturamail,
                'address' => $company->utd_adress,
                'zip' => $company->postnr_utd_adress,
                'city' => $company->postort_utd_adress,
                'email' => $company->email,
                'primary_contact' => $company->sellers->first()->name ?? '',
                'comment' => $request->comment
            ]);

            //TODO прописать константы
            $customerData = [
                'customer' => [
                    'name' => $company->name,
                    'email' => $company->email,
                    'orgnumber' => $company->org_number,
                    'vat' => $company->vat_number ?? '',
                    'address' => $company->utd_adress,
                    'zip' => $company->postnr_utd_adress,
                    'city' => $company->postort_utd_adress,
                    'invoice_email' => $company->fakturamail,
                    'discount_group_id' => $company->discount_group_id,

                    'note' => $company->comment ?? '',
                    'discount' => 10,
                    'credit_wished' => 100000,
                    'credit_max' => 100000,
                    'auto_invoice' => 2,
                    'primary_contact' => 'Jonas Magnusson',
                    'extra_invoice_email' => 0,
                    'insurance' => 2,
                ],
                'contacts' => []
            ];

            if ($contact) {
                $customerData['contacts'][] = $contact->toArray();

            }

            /**
             * @var User $seller
             */
            foreach ($company->sellers as $seller) {
                $customerData['sellers'][] = [
                    'id' => $seller->primary_id,
                    'is_primary' => true
                ];
            }
            $apiService = resolve(ApiService::class);

            $d = $apiService->createCustomer($customerData, session('token'));

            $customer->primary_id = $d->id;
            $customer->save();

            foreach ($d->contacts as $c) {
                Contact::whereEmail($c->email)->update(['primary_id' => $c->id]);
                //$apiService->crmSendInviteContact(session('token'), $c->id);
            }

            $company->status_id = 2;
            $company->custom_status_id = 2;
            $company->in_progress = false;
            $company->in_customer = true;
            $company->save();



        }


        session()->flash('success', 'Företaget skapades');
        return redirect(route(locale() . '.get-company-id', $company->id));

    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getCompanyPrimaryUser(Request $request): JsonResponse
    {
        return response()->json(Company::with(['sellers'])->where('id', $request->company_id)->first()->toArray());
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function getCompany($id)
    {
        /* START TEST TODO DATA */

        try {
            $this->viewData['calendar'] = app('App\Http\Controllers\CRM\CrmTodoController')->calendar();
        } catch (GuzzleException | GraphException $e) {
            $this->viewData['calendar'] = [];
        }
        $this->viewData['active_user'] = $this->loadViewData();
        $this->viewData['todos'] = CrmTodo::whereNull('soft_delete')->get();
        $this->viewData['companies'] = Company::where('in_customer', 1)->get();
        $this->viewData['types'] = ToDoType::all();
        $this->viewData['companyTypes'] = $this->apiService->getCompanyTypes(session('token'));
//        var_dump($this->viewData['companyTypes']);die;
        //TODO move in main controller
        if (Helper::isSuperAdmin()) {
            $this->viewData['sellers'] = User::where('roles', 'like', '%seller%')
                ->whereNull('deleted_at')
                ->get();
        } else {
            $this->viewData['sellers'] = User::where('roles', 'like', '%seller%')
                ->where('is_superadmin', 0)
                ->whereNull('deleted_at')
                ->get();
        }

        foreach ($this->viewData['todos'] as $todo) {
            $todo->load('sellers');
            $todo->load('type');
        }

        $apiService = resolve(ApiService::class);
        $this->viewData['holidays'] = $apiService->getHolidays();

        /* END TEST TODO DATA */
        $user = CurrentSeller::user();
        $this->viewData['statusList'] = Status::whereNull('trash')->get();
        $this->viewData['company'] = Company::where('id', $id)->first();
        $this->viewData['companyId'] = $id;
        $this->viewData['isAssigned'] = $this->isAssigned($user, $this->viewData['company']);
        $this->viewData['company']->load(['customer', 'callList', 'comments' => function ($q) {
            if (!$this->viewData['isAssigned']) {
                $q->whereNotNull('status_name');
            }
        }]);
        $this->viewData['isCustomer'] = !empty($this->viewData['company']->customer->primary_id);
        $this->viewData['customerRabatts'] = [];
        if (!empty($this->viewData['company']->customer->primary_id)) {
            $this->viewData['customerRabatts'] = $this->apiService->getCustomerRabatts(session('token'), $this->viewData['company']->customer->primary_id);
        }
        $this->viewData['customerPrimary'] = 0;
        if (!empty($this->viewData['company']->customer->primary_id)) {
            $this->viewData['customerPrimary'] = $this->viewData['company']->customer->primary_id;
        }
//        $this->viewData['sellers'] = User::where('roles', 'like', '%seller%')->whereNull('deleted_at')->get();
        $this->viewData['attachSellers'] = Company::getAttachedSellers($id)->toArray();
        $this->viewData['comment_form_todo'] = $this->viewData['company']->todos;
        $this->viewData['histories'] = UserLoggingActions::where('entity', 'company')->where('entity_id', $id)->orderBy('updated_at', 'DESC')->get();
        // TODO: change to company related tags
        $this->viewData['tagsCompany'] = $this->viewData['company']->tagsByCompany;
        $this->viewData['tags'] = CompanyTags::all();
        $this->viewData['discountGroups'] = DiscountGroup::all();
        $folders = Folder::rootFolders()->where('company_id', $id)->get();
        $folders->load('children.files', 'filesByCompany');
        $this->viewData['folders'] = $folders;

        return view('crm.company.info', $this->viewData);
    }

    /**
     * TODO move to same Facade or Helper function
     * @param User $user
     * @param Company $company
     * @return bool
     */
    private function isAssigned(User $user, Company $company): bool
    {
        return Helper::isSuperAdmin() || CrmUserCompanies::isAssignedUser($user->id, $company->id) ||
            CrmUserCallLists::isAssignedUser($user->id, $company->callList->pluck('id')->toArray());
    }

    /**
     * @deprecated
     *
     * @param Request $request
     * @return RedirectResponse
     * @throws CreateOrderException
     */
    public function editCompany(Request $request)
    {
        $userSession = session()->get('user');
        $model = Company::findOrFail($request->id);
        $original = $model->getOriginal();
        $model->name = $request->name ?? null;
        $model->utd_adress = $request->utd_adress ?? null;
        $model->postort_utd_adress = $request->postort_utd_adress ?? null;
        $model->email = $request->email ?? null;
        $model->postnr_utd_adress = $request->postnr_utd_adress ?? null;
        $model->fakturamail = $request->fakturamail ?? null;
        $model->vat_number = $request->vat_number ?? null;
        $model->extra_fakturamail = $request->company_invoice_extra_email ?? null;

        if ($request->has('comment')) {
            $model->comment = $request->post('comment');
        }

        if (!$request->ajax()) {
            $model->discount_group_id = $request->discount_group_id ?? null;
            $model->phone = $request->phone ?? null;
        }
        if(!$request->ajax() || \App\Helpers\Helper::isSuperAdmin()) {
            $model->org_number = $request->org_number ?? null;
        }
        if ($request->ajax()) {
            $model->email = $request->email ?? null;
            $model->fakturamail = $request->company_invoice_email ?? $request->fakturamail ?? null;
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
            if (!$request->ajax()) {
                $customerData['customer']['note'] = $model->comment;
                $customerData['customer']['discount_group_id'] = $request->discount_group_id;
            }
            if ((!$request->ajax() || \App\Helpers\Helper::isSuperAdmin()) && isset($request->org_number)) {
                $customerData['customer']['orgnumber'] = $request->org_number;
            }
            if ($request->ajax()) {
                $customerData['customer']['extra_invoice_email'] = $request->company_invoice_extra_email ?? '';
            }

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

        if (!$request->ajax()) {
            session()->flash('success', __('message.success.updated'));
            return redirect(route(locale() . '.get-company-id', $request->id) . '#general_info');
        } else {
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
            return response()->json([
                'message' => __('message.success.updated')
            ]);
        }
    }


    /**
     * @param Request $request
     * @return JsonResponse|void
     */
    public function attachSellerToCompany(Request $request)
    {
        //TODO проверка на ajax
        if (!CrmUserCompanies::where('company_id', '=', $request->company_id)
            ->where('user_id', '=', $request->seller_id)->exists()) {
            $company = Company::find($request->company_id);
            $company->sellers()->attach($request->seller_id);

            $this->userLog(['id' => $request->company_id], ['seller_name' => $request->seller_name], 'company', CurrentSeller::user()->name, CallListController::ACTION_CREATE, CallListController::ASSIGN_NEW_SELLER_TO_COMPANY, 'assign');

            if (!empty($company->customer->primary_id)) {
                $apiService = resolve(ApiService::class);
                $user = User::find($request->seller_id);
                $apiService->syncCustomerSeller(session('token'), $company->customer->primary_id, $user->primary_id, 0, 'attach');
            }
            return response()->json('success');
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function detachSellerToCompany(Request $request)
    {
        //TODO проверка на ajax
        if (CrmUserCompanies::where('company_id', '=', $request->company_id)->where('user_id', '=',
            $request->seller_id)->exists()) {
            $company = Company::find($request->company_id);
            $seller = User::find($request->seller_id);
            $company->sellers()->detach($request->seller_id);

            $this->userLog(['id' => $request->company_id], ['seller_name' => $seller->name], 'company', CurrentSeller::user()->name, CallListController::ACTION_REMOVE, CallListController::DETACH_SELLER_FROM_COMPANY, 'assign');
            if (!empty($company->customer->primary_id)) {
                $apiService = resolve(ApiService::class);
                $user = User::find($request->seller_id);
                $apiService->syncCustomerSeller(session('token'), $company->customer->primary_id, $user->primary_id, 0, 'detach');
            }
            return response()->json('success');
        }

        return response()->json('false');
    }

    /**
     * @param Request $request
     * @throws CreateOrderException
     */
    public function changePrimarySeller(Request $request)
    {
        $primary_seller = CrmUserCompanies::where('company_id', '=', $request->company_id)
            ->where('is_primary', '=', 1)->first();
        $seller_name = User::find($primary_seller->user_id ?? 0);
        $new_primary_seller = User::find($request->seller_id);
        $origin = [
            'id' => $request->company_id,
            'seller_name' => $seller_name['name'] ?? '-'
        ];
        CrmUserCompanies::where('company_id', '=', $request->company_id)->update(['is_primary' => 0]);
        CrmUserCompanies::where('company_id', '=', $request->company_id)
            ->where('user_id', '=', $request->seller_id)->update(['is_primary' => 1]);

        $this->userLog($origin, ['seller_name' => $new_primary_seller['name']], 'company', CurrentSeller::user()->name, CallListController::ACTION_UPDATE, CallListController::CHANGE_PRIMARY_SELLER, 'change');

        $company = Company::find($request->company_id);
        $comment = CrmComments::create([
            'entity' => 'company',
            'user_name' => $new_primary_seller['name'],
            'status_name' => $company->status->name
        ]);
        $company->comments()->attach($comment->id);

        if (!empty($company->customer->primary_id)) {
            $apiService = resolve(ApiService::class);
            $apiService->syncCustomerSeller(session('token'), $company->customer->primary_id, $new_primary_seller->primary_id, 1, 'change');
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getListCompanyByIds(Request $request): JsonResponse
    {
        //TODO проверить метод на использование
        if (isset($request->ids)) {
            $companyIds = CallListCompany::whereIn('call_list_id',
                $request->ids)->pluck('company_id')->toArray();
            $companies = $this->reformateCompany(Company::whereIn('id', $companyIds)->groupBy('id')->paginate(50));

        } else {
            $companies = $this->reformateCompany(Company::paginate(50));
        }

        $status_list = Status::whereNull('trash')->get()->toArray();

        return response()->json([
            'companies' => $companies,
            'status_list' => $status_list,
            'pagination' => (string)$companies->links("pagination::bootstrap-4"), 201
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function filtersCompany(Request $request): JsonResponse
    {
        if (isset($request->ids)) {
            $companyIds = CallListCompany::whereIn('call_list_id',
                $request->ids)->pluck('company_id')->toArray();

            $companies = Company::filterCompany($request->filter, $companyIds);
        } else {
            if (isset($request->filter['assignment'])) {
                switch ($request->filter['assignment']) {
                    case 'me':
                        $companyIds = array_unique(CurrentSeller::user()->userCompanies->pluck('id')->toArray());
                        $companies = Company::filterCompany($request->filter, $companyIds);
                        break;
                    case 'no_assigned':
                        $companyIds = array_unique(CurrentSeller::user()->userCompanies->pluck('id')->toArray());
                        $companies = Company::filterCompany($request->filter, $companyIds, true);
                        break;
                    default:
                        $companies = Company::filterCompany($request->filter);
                }
            } else {
                $companies = Company::filterCompany($request->filter);
            }
        }

        $ids = $companies->pluck('id');
        $companies = $companies->paginate(50);


        $status_list = Status::whereNull('trash')->get()->toArray();

//        dd($this->reformateCompany($companies)->toArray());
        return response()->json([
            'ids' => $ids,
            'companies' => $this->reformateCompany($companies),
            'status_list' => $status_list,
            'pagination' => (string)$companies->links("pagination::bootstrap-4")
        ]);
    }

    /**
     * @param $companies
     */
    public function reformateCompany($companies)
    {
        foreach ($companies as &$company) {
            $company->status_name = $company->status['name'] ?? CallListController::STATUS_NEW;
            $company->users_initials = null;
            $company->updated_at_status = null;
            $primaryUserCompany = CrmUserCompanies::where('company_id', $company->id)
                ->where('is_primary', 1)->first();
            $primarySeller = User::find($primaryUserCompany->user_id ?? 0);
            if ($primarySeller) {
                $initials = explode(' ', $primarySeller->name);
                $company->users_initials = (mb_substr($initials[0], 0, 2) . '. ' . mb_substr($initials[1], 0, 2)) . '.';
                $company->updated_at_status = $primarySeller->updated_at->format('Y-m-d');
            }
        }
        return $companies;
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function uploadFilesCompany(Request $request): RedirectResponse
    {
        return $this->uploadFiles($request, CrmFiles::COMPANY, CurrentSeller::user()->name, new Folder());
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws Exception
     */
    public function removeUploadFile(Request $request): JsonResponse
    {
        //TODO вынести в модель файлов (фолдер контроллрер)
        if ($request->id) {
            $file = CrmFiles::where('id', $request->id);
            $getFile = $file->first();
            app(Filesystem::class)->delete(public_path('./storage/' . $getFile->entity . '/' . $getFile->file_name));
            $company = Company::find($request->company_id);

            $this->userLog(['id' => $request->company_id], ['file_name' => $getFile->file_name], 'company', CurrentSeller::user()->name, CallListController::ACTION_REMOVE, CallListController::DELETE_FILE, 'file');

            $company->files()->attach($request->id);
            $file->delete();
        }

        return response()->json([
            'success' => 'ok',
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function lastSetStatuses(Request $request): JsonResponse
    {
        if ($request->ajax()) {
            $user = \CurrentSeller::user();
            $company = Company::find($request->company_id);
            $isAssigned = $this->isAssigned($user, $company);
            $company->load(['comments' => function ($q) use ($isAssigned) {
                if (!$isAssigned) {
                    $q->whereNotNull('status_name');
                }
                $q->orderByDesc('updated_at')->take(3);
            }]);

            return response()->json($company->comments ?? []);
        }

        return response()->json([]);
    }

    /**
     * @param $company_id
     * @return Application|Factory|View
     */
    public function customerInfo($company_id)
    {
        $company = Company::findOrFail($company_id);
        return view('crm.company.customer', ['company' => $company]);
    }

    public function getCompanyComments(Company $company): JsonResponse
    {
        return response()->json(['data' => $company->comments]);
    }

    public function getCompanyTodos(Company $company): JsonResource
    {
        return TodoResource::collection(
            $company->todos()
                ->whereNull('soft_delete')
                ->orderByDesc('id')
                ->with('type')
                ->get()
        );
    }
}
