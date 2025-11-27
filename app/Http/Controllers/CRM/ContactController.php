<?php
declare(strict_types=1);

namespace App\Http\Controllers\CRM;

use App\Exceptions\ApiService\CreateOrderException;
use App\Exceptions\ApiService\RemoveContactException;
use App\Helpers\Helper;
use App\Http\Requests\CRM\EditContactRequest;
use App\Http\Resources\TodoResource;
use App\Models\CRM\CrmTodo;
use App\Models\CRM\UserLoggingActions;
use App\Services\ApiService;
use CurrentSeller;
use App\Http\Controllers\Controller;
use App\Http\Requests\CRM\AddContactRequest;
use App\Models\CRM\Contact;
use App\Models\CRM\CrmComments;
use App\Models\CRM\CrmFiles;
use App\Models\CRM\Status;
use App\Models\Traits\UploadTrait;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use function Symfony\Component\String\s;

/**
 * ContactController
 */
class ContactController extends Controller
{

    use UploadTrait;
    /**
     * @var array
     */
    public $viewData = [];

    /**
     * @var string[]
     */
    public $helperHistory = [
        'name' => 'Namn',
        'phone_number' => 'Telefon',
        'email' => 'E-postadress',
    ];

    /**
     * @param AddContactRequest $request
     * @return array|Application|RedirectResponse|Redirector
     * @throws CreateOrderException
     */
    public function addNewContact(AddContactRequest $request)
    {
        if ($request->user_role == 'no_account') {
            $accType = 0;
        } else if ($request->user_role == 'buyer_role') {
            $accType = 1;
        } else if ($request->user_role == 'user') {
            $accType = 2;
        } else if ($request->user_role == 'admin') {
            $accType = 3;
        }
        $contact = Contact::create([
            'company_id' => $request->company_id,
            'name' => $request->name,
            'phone_number' => $request->phone_number,
            'email' => $request->email,
            'type' => $request->type ?? 0,
            'has_account' => $request->has_account ?? 0,
            'store_admin' => $request->store_admin ?? 0,
            'account_type' => $accType
        ]);

        // TODO use model event for sync save/update/delete model
        $customerId = $contact->company->customer ? $contact->company->customer->primary_id : false;
        if ($customerId) {
            $api = resolve(ApiService::class);
            $response = $api->crmCreateContact(session('token'), $customerId, $contact->name, $contact->email, $contact->phone_number, $contact->type, $contact->has_account, $contact->store_admin, $accType);
            if ($response->id) {
                $contact->update(['primary_id' => $response->id]);
            }
        }

        $userData = "Namn: $request->name, Användartelefon: $request->phone_number, E-post: $request->email";

        $this->userLog(
            ['id' => $request->company_id],
            ['contact' => $userData],
            'company',
            CurrentSeller::user()->name,
            CallListController::ACTION_CREATE,
            CallListController::ADD_NEW_CONTACT,
            'contact',
            $contact->name
        );

        if ($request->ajax()) {
            return $contact->toArray() + ['remove_url' => route(locale() . '.remove-contact', [$contact->id, $contact->company_id])];
        }
        return redirect(route(locale(). '.get-company-id', $request->company_id) . '#contacts');

    }

    // * @return JsonResponse -  return back() -> return response() переделать
    /**
     * @param Request $request
     * @throws RemoveContactException
     */
    public function removeContact(Request $request)
    {
        // TODO подумать софт делете
        if($request->id) {
            $contact = Contact::find($request->id);
            $userData = "Namn: $contact->name, Användartelefon: $contact->phone_number, E-post: $contact->email";
            $this->userLog(
                ['id' => $request->company_id],
                ['contact' => $userData],
                'company',
                CurrentSeller::user()->name,
                CallListController::ACTION_REMOVE,
                CallListController::REMOVE_CONTACT,
                'contact',
                $contact->name
            );

            Contact::where('id', $request->id)->update([
                'deleted_at' => now()->format('Y-m-d H:i:s')
            ]);
            if ($contact->primary_id) {
                $api = resolve(ApiService::class);
                $api->removeContact(session('token'), $contact->primary_id);
            }

            $routeName = app('router')->getRoutes()->match(app('request')->create(url()->previous()))->getName();
            if (Str::contains($routeName, 'customer-info')) {
                return back();
            }
            // return redirect(route(locale(). '.get-company-id', $request->company_id) . '#contacts');

            return response()->json([
                'success' => 'ok',
            ]);
        }

        return response()->json([
            'failure' => 'error',
        ]);
        // return

        // return back();
    }

    /**
     * @param EditContactRequest $request
     * @return JsonResponse
     * @throws CreateOrderException
     */
    public function editContact(EditContactRequest $request): JsonResponse
    {
        if ($request->user_role == 'no_account') {
            $accType = 0;
        } else if ($request->user_role == 'buyer_role') {
            $accType = 1;
        } else if ($request->user_role == 'user') {
            $accType = 2;
        } else if ($request->user_role == 'admin') {
            $accType = 3;
        }
        if($request->ajax()) {
            if($request['primary_id']) {
                $model = Contact::where([
                    ['primary_id', '=', $request['primary_id']]
                ])->first();
                $original = $model->getOriginal();

                $model->name = $request['name'] ?? null;
                $model->phone_number = $request['phone_number'] ?? null;
                $model->email = $request['email'] ?? null;
                $model->type = $request['type'] ?? 0;
                $model->has_account = (int) $request->has_account;
                $model->store_admin = (int) $request->store_admin;
                $model->account_type = $accType;
                $model->save();

                $this->userLog(
                    $this->historyAdapter($original, $this->helperHistory),
                    $model->getChanges(),
                    'contact',
                    CurrentSeller::user()->name,
                    CallListController::ACTION_UPDATE,
                    CallListController::UPDATE_CONTACT,
                    'contact',
                    $model->name

                );

                if ($model->primary_id) {
                    $api = resolve(ApiService::class);
                    $api->crmEditContact(
                        session('token'),
                        $model->primary_id,
                        $model->name,
                        $model->email,
                        $model->phone_number,
                        $model->has_account,
                        $model->store_admin,
                        $request->send_invitation,
                        $accType
                    );
                }
                return response()->json([
                    'success' => 'ok',
                ]);
            }

            // TODO перевод ошибок
            return response()->json([
                'failure' => 'contact id stop out',
            ]);

        }

        return response()->json([
            'failure' => 'is not ajax',
        ]);
    }

    /**
     * @throws CreateOrderException
     */
    public function sendInvite(Request $request): JsonResponse
    {
        if($request->ajax()) {
            if($request->contact_id !== null) {
                $api = resolve(ApiService::class);
                $model = Contact::where([
                    ['primary_id', '=', $request['contact_id']],
                    ['email', '=', $request['contact_email']]
                ])->first();

                $api->crmSendInviteContact(session('token'), $model->primary_id);
                return response()->json([
                    'success' => __('crm.send_invite_query'),
                ]);
            }
            return response()->json([
                'failure' => 'contact id stop out',
            ]);
        }
        return response()->json([
            'failure' => 'is not ajax',
        ]);
    }

    /**
     * @param Request $request
     */
    public function editHasAccountContact(Request $request)
    {
        if ($request->id && $request->has('has_account')) {
            Contact::whereId($request->id)->update(['has_account' => $request->has_account]);
        }
    }

    /**
     * @param Request $request
     */
    public function editStoreAdminContact(Request $request)
    {
        if ($request->id && $request->has('store_admin')) {
            Contact::whereId($request->id)->update(['store_admin' => $request->store_admin]);
        }
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function getContactById($id)
    {
        $this->viewData['contact'] = Contact::where('id', $id)->first();
        $this->viewData['comment_form_todo'] = $this->viewData['contact']->todos;
        $this->viewData['companyContact'] = $this->viewData['contact']->company;
        $this->viewData['statusList'] = Status::whereNull('trash')->get();
        $this->viewData['histories'] = UserLoggingActions::where('entity', 'contact')
            ->where('entity_id', $id)->orderBy('updated_at', 'DESC')->get();

        return view('crm.contact.index', $this->viewData);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function changeContactStatus(Request $request): JsonResponse
    {
        // TODO вынести сервис `статус`
        // TODO оптимизировать метод

        $status = Status::find($request->status_id);
        $contact = Contact::find($request->id);

        $original = [
            'id' => $request->id,
            'status_name' => Contact::find($request->id)->status->name ?? CallListController::STATUS_NEW
        ];

        $comment = CrmComments::create([
            'comment' => $request->comment_status,
            'entity' => 'contact',
            'user_name' => CurrentSeller::user()->name,
            'status_name' => $status->name
        ]);

        Contact::where('id', $request->id)->update([
            'status_id' => $request->status_id,
        ]);


        $contact->comments()->attach($comment->id);

        if($request->comment_status !== null) {
            $this->userLog(['id' => $request->id],
                ['comment' => $request->comment_status],
                'contact', CurrentSeller::user()->name,
                CallListController::ACTION_CREATE,
                CallListController::ADD_NEW_COMMENT,
                'comment',
                $contact->name
            );
        }

        if($contact->status_id !== (int)$request->status_id) {
            $this->userLog($original,
                ['status_name' => Status::find($request->status_id)->name],
                'contact', CurrentSeller::user()->name,
                CallListController::ACTION_UPDATE,
                CallListController::UPDATE_STATUS,
                'status',
                $contact->name
            );
        }

        $status = Status::find($request->status_id);

        $contact->comments()->attach($comment->id);

        return response()->json([
            'success' => 'ok',
            'status_name' => $status->name,
            'status_color' => $status->color,
        ]);
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function uploadFilesContact(Request $request): RedirectResponse
    {
        // TODO добавить хэш тег как для компаний
        return $this->uploadFiles($request, 'contact', CurrentSeller::user()->name, new Contact());
    }


    public function removeUploadFile(Request $request): JsonResponse
    {
        if($request->id) {
            $file = CrmFiles::where('id', $request->id);
            $getFile = $file->first();
            app(Filesystem::class)->delete(public_path('./storage/' . $getFile->entity.'/'.$getFile->file_name));
            $contact = Contact::find($request->contact_id);

            $this->userLog(
                ['id' => $request->contact_id],
                ['file_name' => $getFile->file_name],
                'contact',
                CurrentSeller::user()->name,
                CallListController::ACTION_REMOVE,
                CallListController::DELETE_FILE,
                'file',
                $contact->name

            );
            $contact->files()->detach($request->id);
            $file->delete();

            return response()->json([
                'success' => 'ok',
            ]);
        }

        return response()->json([
            'failure' => 'error',
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function lastComments(Request $request): JsonResponse
    {
        if($request->ajax()) {
            $isAdmin = Helper::isSuperAdmin();
            $authUser = CurrentSeller::user();
            if (isset($request->primary_contact_id)) {
                $contact = Contact::wherePrimaryId($request->primary_contact_id)->first();
                $contactIsNotNull = $contact !== null ? $contact->comments : [];
                $comments = $isAdmin ? $contactIsNotNull : $contact->commentsBySeller($authUser->name);
            } else {
                $contact = Contact::wherePrimaryId($request->contact_id)->first();
                $contactIsNotNull = $contact !== null ? $contact->comments : [];
                $comments = $isAdmin ? $contactIsNotNull : $contact->commentsBySeller($authUser->name);
            }

            return response()->json($comments ?? []);
        }

        return response()->json([
            'failure' => 'contact id stop out',
        ]);
    }

    public function getTodos(Contact $contact): JsonResource
    {
        return TodoResource::collection(
            $contact->todos()
                ->whereNull('soft_delete')
                ->orderByDesc('id')
                ->get()
        );
    }

}
