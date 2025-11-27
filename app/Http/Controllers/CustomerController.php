<?php

namespace App\Http\Controllers;

use App\Exceptions\ApiService\ApiTokenExpired;
use App\Http\Controllers\CRM\CallListController;
use App\Http\Requests\CreateContactRequest;
use App\Http\Requests\CreateObjectRequest;
use App\Http\Requests\EditContactRequest;
use App\Http\Requests\MoveRentRequest;
use App\Http\Requests\UpdateObjectRequest;
use App\Models\CRM\Contact;
use App\Models\CRM\CrmCustomer;
use App\Models\CRM\ToDoType;
use App\Models\User;
use App\Services\CustomerService;
use CurrentSeller;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Traits\UserLogTrait;

class CustomerController extends Controller
{
    use UserLogTrait;
    /**
     * @var CustomerService
     */
    private $customerService;

    public function __construct(CustomerService $customerService)
    {
        $this->customerService = $customerService;
    }

    /**
     * @deprecated
     *
     * @return Factory|View
     * @throws ApiTokenExpired
     */
    public function objects()
    {
        return view('customer.objects')->with([
            'objects' => $this->customerService->getObjects(),
            'contacts' => $this->customerService->getContacts()
        ]);
    }

    /**
     * @deprecated
     *
     * @return Application|Factory|View
     * @throws ApiTokenExpired
     */
    public function objectsArchive() {
        return view('customer.objects-archive')->with([
            'objects' => $this->customerService->getArchivedObjects(),
            'contacts' => $this->customerService->getContacts()
        ]);
    }

    /**
     * @return Factory|View
     * @throws ApiTokenExpired
     */
    public function contacts()
    {
        $objects = $this->customerService->getObjects();

        return view('customer.contacts')->with([
            'types' => ToDoType::all(),
            'sellers' => User::where('roles', 'like', '%seller%')->whereNull('deleted_at')->get(),
            'contacts' => $this->customerService->getContactsWithObject($objects),
            'objects' => $objects
        ]);
    }

    public function contactsSizes($id)
    {
        $objects = $this->customerService->getObjects();

        return view('customer.contacts-sizes')->with([
            'id' => $id
        ]);
    }

    public function clearDuplicatedContacts() {
        $duplicatedContacts = DB::select('SELECT company_id, `primary_id`, COUNT(*) FROM crm_contacts WHERE primary_id IS NOT NULL GROUP BY company_id, primary_id HAVING COUNT(*) > 1');

        $toRemove = 0;
        $total = 0;
        foreach ($duplicatedContacts as $contact) {

            $duplicatedInstances = DB::select('SELECT * FROM crm_contacts WHERE primary_id = ?', [$contact->primary_id]);

            $iter = 0;
            foreach ($duplicatedInstances as $di) {
                $iter++;
                if ($iter == 1) {
                    $total++;
                    continue;
                }

                $deleted = DB::table('crm_contacts')->where([['id', '=', $di->id]])->delete();

                $toRemove++;
            }
        }
    }

    /**
     * @param $id
     * @param Request $request
     * @return Factory|View
     * @throws ApiTokenExpired
     */
    public function showObject($id, Request $request)
    {
        $dateFrom = $request->get('date_from', now()->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));

        [$objectInfo, $countHyra, $sumHyra, $countMaterial, $sumMaterial, $closedByClient] = $this->customerService->getObjectInfo($id, $dateFrom, $dateTo);

        return view('customer.object')->with([
            'objectInfo' => $objectInfo,
            'countHyra' => $countHyra,
            'sumHyra' => $sumHyra,
            'countMaterial' => $countMaterial,
            'sumMaterial' => $sumMaterial,
            'orders' => $this->customerService->getOrders($id, $dateFrom, $dateTo),
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'contacts' => $this->customerService->getContacts(),
            'closedDate' => $closedByClient
        ]);
    }

    /**
     * @deprecated
     *
     * @param         $id
     * @param Request $request
     *
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     * @throws \App\Exceptions\ApiService\CreateOrderException
     */
    public function unarchiveObject($id, Request $request) {
        $result = $this->customerService->restoreObject($id);
        if ($request->ajax()) {
            return response()->json($result);
        }
        return redirect()->route(locale() . '.customer-objects-archive');
    }


    /**
     * @deprecated
     *
     * @param CreateObjectRequest $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \App\Exceptions\ApiService\CreateOrderException
     */
    public function createObject(CreateObjectRequest $request)
    {
        $result = $this->customerService->createObject(
            $request->post('name'),
            $request->post('address'),
            $request->post('postnummer'),
            $request->post('ort'),
            $request->post('customer_contact_id')
        );

        // TODO: add second contacts in create request
        $secondContactIds = $request->post('second_contacts_id');

        if (!empty($secondContactIds)) {
            $this->customerService->changeSecondaryContactInObject($result->id, [
                'add' => $secondContactIds,
            ]);
        }

        if ($request->ajax()) {
            return response()->json($result);
        }

        $message = 'message.success.new_object';
        if ($request->post('is_duplicate')) {
            $message = 'message.success.duplicate_object';
        }

        return redirect()->route(locale() . '.customer-objects')->with(['success' => $message]);
    }

    public function exportObject($id, Request $request)
    {
        $dateFrom = $request->get('date_from', now()->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));

        [
            $objectInfo,
            $countHyra,
            $sumHyra,
            $countMaterial,
            $sumMaterial
        ] = $this->customerService->getObjectInfo($id, $dateFrom, $dateTo);

        return \PDF::loadView('pdf.object', [
            'objectInfo' => $objectInfo,
            'countHyra' => $countHyra,
            'sumHyra' => $sumHyra,
            'countMaterial' => $countMaterial,
            'sumMaterial' => $sumMaterial,
        ])->download('object_' . str_replace(' ', '_', $objectInfo['object']['name']) . '.pdf');
    }

    /**
     * @deprecated
     *
     * @param $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \App\Exceptions\ApiService\CreateOrderException
     */
    public function closeObject($id)
    {
        $this->customerService->closeObject($id);
        return redirect()->route(locale() . '.customer-objects')->with(['success' => 'message.success.close_object']);
    }

    /**
     * @param CreateContactRequest $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \App\Exceptions\ApiService\CreateOrderException
     */
    public function createContact(CreateContactRequest $request)
    {
        $customer = Contact::where('email', '=', $request->post('email'))->first();
        $types = [
            'no_account' => 0,
            'buyer_role' => 1,
            'user' => 2,
            'admin' => 3
        ];
        if (empty($customer)) {
            $hasAccount = 0;
            $shopAdmin = 0;
            if ($request->post('user_role') == 'buyer_role' || $request->post('user_role') == 'user') {
                $hasAccount = 1;
            } else if ($request->post('user_role') == 'admin') {
                $hasAccount = 1;
                $shopAdmin = 1;
            }

            $accountType = !empty($request->post('account_type')) ? $request->post('account_type') : $request->post('user_role');
            if (!is_numeric($accountType)) {
                $accountType = $types[$accountType];
            }
            $contact = $this->customerService->createContact(
                $request->post('name'),
                $request->post('email'),
                $request->post('phone'),
                $request->post('type'),
                $hasAccount,
                $shopAdmin,
                $accountType
            );

            if ($request->ajax()) {
                return response()->json($contact);
            } else {
                return redirect()->route(locale() . '.customer-contacts')->with(['success' => 'message.success.new_contact']);
            }
        } else {
            if ($request->ajax()) {
                return response()->json([
                    'status' => false,
                    'errors' => [
                        'email' => 'contains duplicate'
                    ]
                ]);
            } else {
                session()->flash('error-message', __('message.failed.contact_failed_email'));
                return redirect()->route(locale() . '.customer-contacts')->with(['error' => 'message.failed.contact_failed_email']);
            }

        }
    }

    /**
     * @param EditContactRequest $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \App\Exceptions\ApiService\CreateOrderException
     */
    public function editContact(EditContactRequest $request)
    {
        $this->customerService->editContact(
            $request->post('id'),
            $request->post('edit_name'),
            $request->post('edit_email'),
            $request->post('edit_phone'),
            $request->post('edit_type'),
            $request->post('edit_user_role')
        );

        return redirect()->route(locale() . '.customer-contacts')->with(['success' => 'message.success.edit_contact']);
    }

    /**
     * @param $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \App\Exceptions\ApiService\CreateOrderException
     */
    public function removeContact($id)
    {
        $this->customerService->removeContact($id);
        return redirect()->route(locale() . '.customer-contacts')->with(['success' => 'message.success.remove_contact']);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \App\Exceptions\ApiService\CreateOrderException
     */
    public function changeContact(Request $request)
    {
        $this->customerService->changeContactInObject(
            $request->post('object_id'),
            $request->post('customer_contact_id')
        );
        return redirect()->route(locale() . '.customer-objects')->with(['success' => 'message.success.update_object']);
    }

    /**
     * @deprecated
     *
     * @param UpdateObjectRequest $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \App\Exceptions\ApiService\RemoveContactException
     */
    public function updateObject(UpdateObjectRequest $request)
    {
        $objectId = $request->post('object_id');
        $objectInfo = $this->customerService->getObjectInfo($objectId)[0] ?? [];

        $this->customerService->updateObjectInfo(
            $objectId,
            $request->post('customer_contact_id') ?? $objectInfo['object']['customer_contact_id'] ?? 0,
            $request->post('name') ?? $objectInfo['object']['name'] ?? '',
            $request->post('address') ?? $objectInfo['object']['address'] ?? '',
            $request->post('postnummer') ?? $objectInfo['object']['zip'] ?? '',
            $request->post('ort') ?? $objectInfo['object']['ort'] ?? ''
        );

        $secondaryContactData = [];
        if ($request->has('secondary_contact_add')) {
            $secondaryContactData['add'] = $request->post('secondary_contact_add');
        }

        if ($request->has('secondary_contact_remove')) {
            $secondaryContactData['remove'] = $request->post('secondary_contact_remove');
        }

        // TODO: add to update request in API
        if (!empty($secondaryContactData)) {
            $this->customerService->changeSecondaryContactInObject(
                $request->post('object_id'),
                $secondaryContactData
            );
        }

        return redirect()->route(locale() . '.customer-objects')->with(['success' => 'message.success.update_object']);
    }

    /**
     * @deprecated
     *
     * @param $id
     * @param Request $request
     * @return Application|Factory|View
     * @throws ApiTokenExpired
     */
    public function moveObject($id, Request $request)
    {
        return view('customer.object-move-tools', [
            'isMessage' => empty($request->session()->get('success'))
        ])->with(
            $this->customerService->getRentedTools($id) +
            ['objects' => $this->customerService->getObjects()]
        );
    }

    /**
     * @param $id
     * @param Request $request
     * @return Application|Factory|View
     * @throws ApiTokenExpired
     */
    public function moveObjectPost($id, MoveRentRequest $request)
    {
        $data = [
            'objectId' => $id,
            'nextObjectId' => $request->post('next_object_id'),
            'date' => $request->post('date'),
            'rent' => []
        ];
        foreach ($request->post('products') as $type => $item) {
            foreach ($item as $tool) {
                if ($type == 'tools') {
                    if (isset($tool['id']) && !empty($tool['id'])) {
                        $data['rent']['tool'][] = ['id' => $tool['id']];
                    }
                } else {
                    if (isset($tool['id']) && !empty($tool['id'])) {
                        $data['rent']['loan'][] = ['id' => $tool['id'], 'amount' => $tool['amount']];
                    }
                }
            }
        }
        $answer = $this->customerService->moveRents($data);
        if (isset($answer['errors']) && count($answer['errors'])) {
            return redirect(route(locale(). '.object-move-tools', $id))->with([
                'conflicts' => __('message.failed.move_rents'),
                'items' => $answer['errors']
            ]);
        }

        return redirect(route(locale(). '.object-move-tools', $id))->with([
            'success' => __('message.success.move_rents', [
                'From' => $answer['from'] ?? "",
                'To' => $answer['to'] ?? ""
            ])
        ]);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \App\Exceptions\ApiService\CreateOrderException
     */
    public function secondaryContact(Request $request)
    {
        $this->customerService->changeSecondaryContactInObject(
            $request->post('object_id'),
            $request->only(['add', 'remove'])
        );
        return redirect()->route(locale() . '.customer-objects')->with(['success' => 'message.success.update_object']);
    }
}
