<?php
declare(strict_types=1);

namespace App\Http\Controllers\CRM;

use App\Helpers\Helper;
use App\Http\Resources\TodoExtendedResource;
use App\Mail\CRM\AcceptTodoEmail;
use App\Mail\CRM\CreateTodoEmail;
use App\Mail\CRM\DeclineTodoEmail;
use App\Models\Traits\UserLogTrait;
use App\Services\ApiService;
use App\TimeZones\TimeZones;
use Carbon\Carbon;
use \CurrentSeller;
use App\Http\Controllers\Controller;
use App\Http\Requests\CRM\AddTodoRequest;
use App\Models\CRM\Company;
use App\Models\CRM\Contact;
use App\Models\CRM\CrmTodo;
use App\Models\CRM\CrmTodoUsers;
use App\Models\CRM\ToDoType;
use App\Models\User;
use Exception;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;
use Microsoft\Graph\Exception\GraphException;
use Beta\Microsoft\Graph\Model\Event;
use Illuminate\Routing\Redirector;
use Microsoft\Graph\Graph;
use Microsoft\Graph\Model;
use App\TokenStore\TokenCache;
use App\Models\CRM\CrmComments;
use App\Mail\MailSender\MailSender;

/**
 * CrmTodoController
 */
class CrmTodoController extends Controller
{
    use UserLogTrait;
    /**
     * @var array
     */
    public $viewData = [];

    /**
     * Display a listing of the resource.
     *
     * @return Application|Factory|View
     * @throws Exception
     */
    public function index()
    {
        try {
            $this->viewData['calendar'] = $this->calendar();
        } catch (GuzzleException | GraphException $e) {
            $this->viewData['calendar'] = [];
        }
        $this->viewData['active_user'] = $this->loadViewData();
        $this->viewData['todos'] = CrmTodo::whereNull('soft_delete')->with(['contact'])->get();
        $this->viewData['companies'] = Company::where('in_customer', 1)->get();
        $this->viewData['types'] = ToDoType::all();
        //TODO move in main controller
        if(Helper::isSuperAdmin()) {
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

        return view('crm.todo.index', $this->viewData);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Application|Factory|View
     */
    public function create()
    {
        $this->viewData['todos'] = CrmTodo::whereNull('soft_delete')->get();
        $this->viewData['companies'] = Company::all();
        $this->viewData['types'] = ToDoType::all();
        //TODO move in main controller
        if(Helper::isSuperAdmin()) {
            $this->viewData['sellers'] = User::where('roles', 'like', '%seller%')
                ->whereNull('deleted_at')
                ->get();
        } else {
            $this->viewData['sellers'] = User::where('roles', 'like', '%seller%')
                ->where('is_superadmin', 0)
                ->whereNull('deleted_at')
                ->get();
        }

        return view('crm.todo.create', $this->viewData);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param AddTodoRequest $request
     * @param CrmTodo $crmTodo
     * @return JsonResponse
     */
    public function store(AddTodoRequest $request, CrmTodo $crmTodo): JsonResponse
    {
        if($request->only_this) {
            $todo = $this->onlyThisTodo($request, $crmTodo);
        }

        if($request->this_features_tasks) {
            $todo = $this->thisTodoAndFeaturesTodos($request, $crmTodo);
        }

        $viewData = $this->loadViewData();
        $graph = $this->getGraph();

        if (!empty($graph) && isset($viewData['userTimeZone']) && !empty($viewData['userTimeZone'])) {
            $newEvent = [
                'subject' => $request->header,
                'start' => [
                    'dateTime' => $request->task_date_start . ' ' . $request->task_date_start_time,
                    'timeZone' => $viewData['userTimeZone']
                ],
                'end' => [
                    'dateTime' => $request->task_date_end . ' ' . $request->task_date_end_time,
                    'timeZone' => $viewData['userTimeZone']
                ],
                'body' => [
                    'content' => $request->description,
                    'contentType' => 'text'
                ]
            ];
            if (!empty($request->invitesEnabled)) {
                $attendeeAddresses = [];
                if ($request->has('hidden_contact_id')) {
                    $crmTodo->contact_id = $request->hidden_contact_id == 0 ? null : $request->hidden_contact_id;
                } else {
                    $crmTodo->contact_id = $request->contact_id ?? null;
                }
                $contact = Contact::find($crmTodo->contact_id);
                if ($contact) {
                    $attendeeAddresses[] = $contact->email;
                }


                $attendees = [];

                foreach ($attendeeAddresses as $attendeeAddress) {
                    $attendees[] = [
                        'emailAddress' => [
                            'address' => $attendeeAddress
                        ],
                        'type' => 'required'
                    ];
                }
                $newEvent['attendees'] = $attendees;
            }
            $response = $graph->createRequest('POST', '/me/events')
                ->attachBody($newEvent)
                ->setReturnType(Model\Event::class)
                ->execute();
        }

        if($request->only_this === null && $request->this_features_tasks === null) {
            $todo = $this->createNewTodo($request, $crmTodo);
            $todo->load('sellers');
            $todo->load('type');
            $todo->load('contact');
        }


        return response()->json($todo);
    }

    /**
     * @param $request
     * @param $crmTodo
     * @return array
     */
    public function thisTodoAndFeaturesTodos($request, $crmTodo): array
    {
        $newTodo = $this->createNewTodo($request, $crmTodo);
        $oldTodo = $this->oldTodo($request, $newTodo);
        $newTodo->load('sellers');
        $oldTodo->load('sellers');
        $newTodo->load('contact');
        $oldTodo->load('contact');
        return [
            'todo' => $newTodo,
            'todo_type' => $newTodo->type,
            'old_todo' => $oldTodo ?? [],
            'old_todo_type' => $oldTodo->type ?? [],
            'need_to_change' => 'this_features_tasks'
        ];
    }

    /**
     * @param $request
     * @param $crmTodo
     * @return array
     */
    public function onlyThisTodo($request, $crmTodo): array
    {
        $newTodo = $this->createNewTodo($request, $crmTodo, true);
        $oldTodo = $this->oldTodo($request);
        $newTodo->load('sellers');
        $oldTodo->load('sellers');
        $newTodo->load('contact');
        $oldTodo->load('contact');
        return [
            'todo' => $newTodo,
            'todo_type' => $newTodo->type,
            'old_todo' => $oldTodo ?? [],
            'old_todo_type' => $oldTodo->type ?? [],
            'need_to_change' => 'only_this'
        ];
    }

    /**
     * @param $request
     * @param null $restrictions
     * @return mixed
     */
    public function oldTodo($request, $restrictions = null)
    {
        $todo = CrmTodo::where('id', $request->id)->whereNull('soft_delete')->first();
        if($todo !== null) {
            $executionDates = $todo->exception_date !== null ? (array)json_decode($todo->exception_date) : [];

            if($restrictions !== null && $request->exception_date) {
                $repeatToDate = new Carbon($todo->repeat_to_date);
                $exceptionDate = new Carbon($request->exception_date);

                if ($repeatToDate->gte($exceptionDate)) {
                    $todo->repeat_to_date = $exceptionDate->subDays(1)->format('Y-m-d H:i:s');
                }
            } else {
                if($request->exception_date !== null) {
                    $executionDates[] = "{$request->exception_date}";
                }
            }

            $todo->exception_date = json_encode($executionDates ?? [],JSON_FORCE_OBJECT);
            $todo->update();
        }

        return $todo ?? [];
    }


    /**
     * @param AddTodoRequest $request
     * @param $crmTodo
     * @param bool $zeroPeriod
     * @return mixed
     */
    public function createNewTodo($request, $crmTodo, bool $zeroPeriod=false)
    {
        $crmTodo->header = $request->header;
        $crmTodo->type_id = $request->type_id == 0 ? null : $request->type_id;
        $crmTodo->description = $request->description;

        if(isset($request->hidden_company_id)) {
            $crmTodo->company_id = $request->hidden_company_id == 0 ? null : $request->hidden_company_id;
        } else {
            $crmTodo->company_id = $request->company_id == 0 ? null : $request->company_id;
        }

        $crmTodo->repeat_to_date = $request->repeat_to_date;

        $crmTodo->is_private = 0;
        if (isset($request->privacy_status) && $request->privacy_status) {
            $crmTodo->is_private = 1;
            $crmTodo->company_id = null;
        }

        if($request->parent_id !== null) {
            $crmTodo->parent_id = $request->parent_id;
        }

        if($zeroPeriod){
            $crmTodo->parent_id = $request->id;
            $crmTodo->repeated_every_day = 0;
            $crmTodo->repeated_every_week = 0;
            $crmTodo->repeated_every_month = 0;
            $crmTodo->repeated_every_year = 0;
            $crmTodo->repeat_to_date = null;
        } else {
            $crmTodo->repeated_every_day = $request->repetition_period === 'repeated_every_day' ? 1 : 0;
            $crmTodo->repeated_every_week = $request->repetition_period === 'repeated_every_week' ? 1 : 0;
            $crmTodo->repeated_every_month = $request->repetition_period === 'repeated_every_month' ? 1 : 0;
            $crmTodo->repeated_every_year = $request->repetition_period === 'repeated_every_year' ? 1 : 0;
        }

        if($request->has('hidden_contact_id')) {
            $crmTodo->contact_id = $request->hidden_contact_id == 0 ? null : $request->hidden_contact_id;
        } else {
            $crmTodo->contact_id = $request->contact_id ?? null;
        }

        $crmTodo->task_date_start = $request->task_date_start . ' ' . $request->task_date_start_time;
        $crmTodo->task_date_end = $request->task_date_end . ' ' . $request->task_date_end_time;
        $crmTodo->author_task_id = $request->author_task_id;

        $contact = Contact::find($crmTodo->contact_id);

        $crmTodo->save();

        $company = Company::find($crmTodo->company_id);
        $todo = $crmTodo->toArray();
        $todoData = "Namn: {$todo['header']}, Beskrivning: {$todo['description']}, Start datum: {$todo['task_date_start']}, Slutdatum: {$todo['task_date_end']}";
        if($crmTodo->company_id !== null) {
            $this->userLog(
                ['id' => $crmTodo->company_id], ['todo' => $todoData],
                'company', CurrentSeller::user()->name,
                CallListController::ACTION_CREATE,
                CallListController::CREATE_TODO, 'company',$company->name);
        }

        if($crmTodo->contact_id !== null) {

            $this->userLog(
                ['id' => $crmTodo->contact_id],
                ['todo' => $todoData],
                'contact', CurrentSeller::user()->name,
                CallListController::ACTION_CREATE,
                CallListController::CREATE_TODO, 'contact',
                $contact->name
            );
        }

        if($request->sellers_id !== null) {
            if(count($request->sellers_id) > 0 && $request->sellers_id[0] != 0) {
                CrmTodo::find($crmTodo->id)->sellers()->detach();
                CrmTodo::find($crmTodo->id)->sellers()->attach($request->sellers_id);
            }

        }

        return $crmTodo;
    }

    /**
     *
     * @param CrmTodo $crmTodo
     * @return JsonResource
     */
    public function get(CrmTodo $crmTodo): JsonResource
    {
        $crmTodo->load('sellers');

        return new TodoExtendedResource($crmTodo);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $id
     * @return JsonResponse
     */
    public function edit($id): JsonResponse
    {
        $this->viewData['todo'] = CrmTodo::whereNull('soft_delete')->with('contact')->find($id);
        $this->viewData['selected_sellers'] = $this->viewData['todo']->sellers;
        $this->viewData['todos'] = CrmTodo::whereNull('soft_delete')->with('contact')->get();
        $this->viewData['companies'] = Company::all();
        $this->viewData['types'] = ToDoType::all();
        //TODO move in main controller
        if(Helper::isSuperAdmin()) {
            $this->viewData['sellers'] = User::where('roles', 'like', '%seller%')
                ->whereNull('deleted_at')
                ->get();
        } else {
            $this->viewData['sellers'] = User::where('roles', 'like', '%seller%')
                ->where('is_superadmin', 0)
                ->whereNull('deleted_at')
                ->get();
        }
        $this->viewData['company_contacts'] = $this->getCompanyAndContacts($this->viewData['todo']->company_id);
        $this->viewData['todo_type'] = $this->viewData['todo']->type;


        foreach ($this->viewData['todo'] as $todo) {
            $todo->load('sellers');
        }

        return response()->json([
            'data' => $this->viewData,
        ]);
    }

    public function addTodoComment(Request $request) {
        $contactItem = Contact::where('id', $request->contactId)->first();
        $comment = CrmComments::create([
            'entity' => 'contact',
            'comment' => $request->comment,
            'user_name' => CurrentSeller::user()->name
        ]);
        $contactItem->comments()->attach($comment->id);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param AddTodoRequest $request
     * @return JsonResponse
     */
    public function update(AddTodoRequest $request): JsonResponse
    {
        $crmTodo = CrmTodo::find($request->id);
        $original = $crmTodo->getOriginal();
        $crmTodo->header = $request->header;
        $crmTodo->type_id = $request->type_id == 0 ? null : $request->type_id;
        $crmTodo->description = $request->description;
        $crmTodo->repeat_to_date = $request->repeat_to_date;
        $crmTodo->company_id = $request->company_id == 0 ? null : $request->company_id;
        $crmTodo->contact_id = $request->contact_id ?? null;
        $crmTodo->repeated_every_day = $request->repetition_period === 'repeated_every_day' ? 1 : 0;
        $crmTodo->repeated_every_week = $request->repetition_period === 'repeated_every_week' ? 1 : 0;
        $crmTodo->repeated_every_month = $request->repetition_period === 'repeated_every_month' ? 1 : 0;
        $crmTodo->repeated_every_year = $request->repetition_period === 'repeated_every_year' ? 1 : 0;

        $noticeContent = 'Default notice';
        if ($request->is_comment_required && $request->update_comment) {
            if (!empty($request->reschedule_notice)) {
                $noticeContent = $request->reschedule_notice;
            }

            $contactItem = Contact::where('id', $request->contact_id)->first();
            $comment = CrmComments::create([
                'entity' => 'contact',
                'comment' => $noticeContent,
                'user_name' => CurrentSeller::user()->name
            ]);
            if (!empty($contactItem)) {
                $contactItem->comments()->attach($comment->id);
            }
        }

        if ($request->has('change_date_strategy') && $request->get('change_date_strategy') !== 'all') {
            if ($request->get('change_date_strategy') == 'time') {
                $crmTodo->task_date_start = (new Carbon($crmTodo->task_date_start))->format('Y-m-d')
                    . ' ' . $request->task_date_start_time;

                $crmTodo->task_date_end = (new Carbon($crmTodo->task_date_start))->format('Y-m-d')
                    . ' ' . $request->task_date_end_time;
            }
        } else {
            $crmTodo->task_date_start = $request->task_date_start . ' ' . $request->task_date_start_time;
            $crmTodo->task_date_end = $request->task_date_end . ' ' . $request->task_date_end_time;
        }

        $crmTodo->is_private = 0;
        if (isset($request->privacy_status) && $request->privacy_status) {
            $crmTodo->is_private = 1;
            $crmTodo->company_id = null;
        }

        $crmTodo->update();

        if($request->sellers_id !== null) {
            $crmTodo->sellers()->sync($request->sellers_id);
        }

        //$this->updateParentTodo($crmTodo);
        $contact = Contact::find($request->id);
        if ((int)$request->company_id !== 0) {
            $original['id'] = $request->company_id;
            $this->userLog($original,
                $crmTodo->getChanges(),
                'company',
                CurrentSeller::user()->name,
                CallListController::ACTION_UPDATE,
                CallListController::UPDATE_TODO,
                'company',
                $contact->name
            );
        }

        if ((int)$request->contact_id !== 0) {
            $original['id'] = $request->contact_id;

            $this->userLog($original,
                $crmTodo->getChanges(),
                'contact',
                CurrentSeller::user()->name,
                CallListController::ACTION_UPDATE,
                CallListController::UPDATE_TODO,
                'contact',
                $contact->name
            );
        }

        $crmTodo->refresh();
        $crmTodo->load('sellers');
        $crmTodo->load('contact');

        return response()->json([
            'todo' => $crmTodo,
            'todo_type' => $crmTodo->type,
            'need_to_change' => 'all_tasks'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Request $request
     * @return mixed
     */
    public function destroy(Request $request)
    {
        $deletedTodo = CrmTodo::find($request->id);
        $todo = $deletedTodo->toArray();
        $need_to_change = '';
        if($request->only_this) {
            if($deletedTodo->exception_date !== null) {
                $executionDates = (array)json_decode($deletedTodo->exception_date);
            }

            if($request->exception_date !== null) {
                $executionDates[] = "{$request->exception_date}";
            }

            $deletedTodo->exception_date = json_encode($executionDates ?? [],JSON_FORCE_OBJECT);
            $deletedTodo->save();

            $todoData = "Namn: {$todo['header']}, Beskrivning: {$todo['description']}";
            $this->userLog(['id' => $deletedTodo->company_id ?? $deletedTodo->id],['contact' => $todoData], 'company', CurrentSeller::user()->name, CallListController::ACTION_REMOVE, CallListController::DELETE_TODO, 'company');
            $need_to_change = 'only_this';
        }

        if($request->this_features_tasks) {
            $deletedTodo->task_date_start = $request->exception_date;
            $deletedTodo->task_date_end = $request->exception_date;
            $deletedTodo->save();

            $todoData = "Namn: {$todo['header']}, Beskrivning: {$todo['description']}";
            $this->userLog(['id' => $deletedTodo->company_id ?? $deletedTodo->id],['contact' => $todoData], 'company', CurrentSeller::user()->name, CallListController::ACTION_REMOVE, CallListController::DELETE_TODO, 'company');
            $need_to_change = 'this_features_tasks';
            $deletedTodo->load('sellers');
        }

        if($request->only_this === null && $request->this_features_tasks === null) {
            $deletedTodo->sellers()->detach();
            $deletedTodo->soft_delete = Carbon::now()->toDateTimeString();
            $deletedTodo->save();

            $todoData = "Namn: {$todo['header']}, Beskrivning: {$todo['description']}";
            $this->userLog(['id' => $deletedTodo->company_id ?? $deletedTodo->id],['contact' => $todoData], 'company', CurrentSeller::user()->name, CallListController::ACTION_REMOVE, CallListController::DELETE_TODO, 'company');
            $need_to_change = 'all_tasks';
            $deletedTodo->load('sellers');
        }

        return [
            'todo' => $deletedTodo,
            'need_to_change' => $need_to_change
        ];
    }

    public function destroyOutlook(Request $request) {
        if($request->outlookId !== null) {
            $graph = $this->getGraph();

            $getEventsUrl = '/me/events/'.$request->outlookId;

            $response = $graph->createRequest('DELETE', $getEventsUrl)
                ->setReturnType(Model\Event::class)
                ->execute();


            return response()->json($response);
        }

        return response()->json('No outlook id passed');
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getContactByCompanyId(Request $request): JsonResponse
    {
        if ((int)$request->company_id !== 0) {
            $company = Company::find($request->company_id);

            return response()->json([
                'contacts' => $company->contacts()->orderBy('name')->get(),
            ]);

        } else {
            return response()->json([
                'failure' => 'error',
            ]);
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getTodoByContactId(Request $request): JsonResponse
    {
        // TODO refactor
        if(isset($request->primary_contact_id)) {
            $contact = Contact::wherePrimaryId($request->primary_contact_id)->first();
        } else {
            $contact = Contact::find($request->contact_id);
        }

        if(!$contact) {
            return response()->json([
                'todo' => [],
                'todos_profile_contact' => [],
                'contact' => $contact ?? [],
                'current_user' => CurrentSeller::user()
            ]);
        }

        $todos = CrmTodo::where('contact_id', $contact->id)->whereNull('soft_delete')->whereNull('time_done')->get();
        $todos_profile_contact = CrmTodo::where('contact_id', $contact->id)->whereNull('soft_delete')->whereNull('time_done')->get();

        if($todos_profile_contact !== null) {
            $todos_profile_contact->load('sellers');
        }

        if($todos !== null) {
            $todos->load('sellers');

            return response()->json([
                'todo' => $todos,
                'todos_profile_contact' => $todos_profile_contact,
                'contact' => $contact ?? [],
                'current_user' => CurrentSeller::user()
            ]);
        }

        return response()->json([
            'failure' => 'no todo',
        ]);
    }

    /**
     * @param $id
     * @return array
     */
    public function getCompanyAndContacts($id): array
    {
        if ($id !== null) {
            $company = Company::find($id);
            return [
                'company' => $company,
                'contacts' => $company->contacts,
            ];
        }
        return [
            'company' => [],
            'contacts' => [],
        ];
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getTodoList(Request $request): JsonResponse
    {
        $todoList = CrmTodo::whereNull('soft_delete')
            ->whereHas('sellers', function ($q) {
                $q->where('users.id', '=', CurrentSeller::user()->id);
            })
            ->orWhere('crm_todo.author_task_id', CurrentSeller::user()->id)
            ->get();

        $todoList->load(['sellers']);
        return response()->json([
            'todoList' => $todoList,
            'id' => CurrentSeller::user()->id
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function acceptTodo(Request $request): JsonResponse
    {
        $todo = CrmTodo::findOrFail($request->post('id'));
        $inviteStatus = $todo->sellers()->where('users.id', CurrentSeller::user()->id)->first()->pivot->invite_status;
        if (is_null($inviteStatus)) {
            $todo->sellers()->updateExistingPivot(CurrentSeller::user()->id,
                ['invite_status' => CrmTodo::INVITE_ACCEPT]);
            $todo->load(['sellers', 'type']);
            MailSender::send(new AcceptTodoEmail($todo, CurrentSeller::user()));
            return response()->json($todo);
        }
        return response()->json(['errors' => ''], 409);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function declineTodo(Request $request): JsonResponse
    {
        $todo = CrmTodo::findOrFail($request->post('id'));
        $inviteStatus = $todo->sellers()->where('users.id', CurrentSeller::user()->id)->first()->pivot->invite_status;
        if (is_null($inviteStatus)) {
            $todo->sellers()->updateExistingPivot(CurrentSeller::user()->id,
                ['invite_status' => CrmTodo::INVITE_DECLINE]);
            $todo->load(['sellers', 'type']);
            MailSender::send(new DeclineTodoEmail($todo, CurrentSeller::user()));
            return response()->json($todo);
        }
        return response()->json(['errors' => ''], 409);
    }

    /**
     * @return JsonResponse
     */
    public function showUnfinishedTodo(): JsonResponse
    {
        $user = CurrentSeller::user();
        $todoIds = CrmTodoUsers::where('user_id', $user->id)->pluck('todo_id');

        return response()->json([
                'unfinishedTodo' => CrmTodo::whereNull('soft_delete')->whereIn('id',
                    $todoIds)->whereNull('time_done')->get(),
                'currentUser' => $user
            ]

        );
    }

    /**
     * @param CrmTodo $crmTodo
     */
    public function updateParentTodo(CrmTodo $crmTodo)
    {
        $mainTodo = CrmTodo::find($crmTodo->id);
        $mainTodo->exception_date = null;
        $mainTodo->update();
        $parentCrmTodos = CrmTodo::where('parent_id', $crmTodo->id)->get();

        if(count($parentCrmTodos) > 0) {
            foreach ($parentCrmTodos as $parentCrmTodo) {
                $parentCrmTodo->soft_delete = Carbon::now()->toDateTimeString();
                $parentCrmTodo->update();

                CrmTodo::find($parentCrmTodo->id)->sellers()->detach();
            }
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function todoDone(Request $request): JsonResponse
    {
        if($request->id !== null) {
            $todo = CrmTodo::find($request->id);
            $todo->time_done = Carbon::now()->toDateTimeString();
            $todo->comment_after_done = $request->comment_after_done;
            $todo->update();

            return response()->json($todo);
        }

        return response()->json('no id');
    }



    /**
     * @return JsonResponse
     * @throws GuzzleException
     * @throws GraphException
     * @throws Exception
     */
    public function calendar(): JsonResponse
    {
        $viewData = $this->loadViewData();
        if(isset($viewData['userTimeZone'])) {
            $graph = $this->getGraph();
            $timezone = TimeZones::getTzFromWindows($viewData['userTimeZone']);
            $startOfWeek = new \DateTimeImmutable('sunday -5 month', $timezone);
            $endOfWeek = new \DateTimeImmutable('sunday +5 month', $timezone);

            $viewData['dateRange'] = $startOfWeek->format('M j, Y') . ' - ' . $endOfWeek->format('M j, Y');

            $queryParams = [
                'startDateTime' => $startOfWeek->format(\DateTimeInterface::ISO8601),
                'endDateTime' => $endOfWeek->format(\DateTimeInterface::ISO8601),
                '$select' => 'subject,organizer,start,end,body,bodyPreview,allowNewTimeProposals,
            attendees,cancelledOccurrences,hasAttachments,hideAttendees,transactionId,type,calendar,importance,isAllDay,
            isCancelled,isDraft,isOnlineMeeting,isOrganizer,occurrenceId,recurrence,responseStatus,sensitivity,showAs,
            seriesMasterId,recurrence,occurrenceId',
                '$orderby' => 'start/dateTime',
                '$top' => 50
            ];

            $getEventsUrl = '/me/calendarView?' . http_build_query($queryParams);
//        $getEventsUrl = '/me/events';

            $events = $graph->createRequest('GET', $getEventsUrl)
                ->addHeaders(['Prefer' => 'outlook.timezone="' . $viewData['userTimeZone'] . '"'])
                ->setReturnType(Model\Event::class)
                ->execute();

            $messageFromCalendar = [];

            foreach ($events as $event) {
                $messageFromCalendar[] = [
                    'id' => $event->getId(),
                    'subject' => $event->getSubject(),
                    'startDay' => $event->getStart()->getDateTime(),
                    'endDay' => $event->getEnd()->getDateTime(),
                    'organizer' => [
                        'name' => $event->getOrganizer()->getEmailAddress()->getName(),
                        'email' => $event->getOrganizer()->getEmailAddress()->getAddress()
                    ],
                    'body' => $event->getBodyPreview(),
                ];
            }

            return response()->json($messageFromCalendar);
        }

        return response()->json([]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws GraphException
     * @throws GuzzleException
     */
    public function updateEvent(Request $request): JsonResponse
    {
        $request->validate([
            'eventSubject' => 'nullable|string',
            'eventAttendees' => 'nullable|string',
            'eventStart' => 'required|date',
            'eventEnd' => 'required|date',
            'eventBody' => 'nullable|string'
        ]);

        $viewData = $this->loadViewData();
        $graph = $this->getGraph();
        $attendeeAddresses = explode(';', $request->eventAttendees);
        $attendees = [];

        foreach($attendeeAddresses as $attendeeAddress)
        {
            array_push($attendees, [
                'emailAddress' => [
                    'address' => $viewData['userEmail']
                ],
                'type' => 'required'
            ]);
        }

        $updateEvent = [
            'subject' => $request->eventSubject,
            'attendees' => $attendees,
            'start' => [
                'dateTime' => $request->eventStart,
                'timeZone' => $viewData['userTimeZone']
            ],
            'end' => [
                'dateTime' => $request->eventEnd,
                'timeZone' => $viewData['userTimeZone']
            ],
            'body' => [
                'content' => $request->eventBody,
                'contentType' => 'text'
            ]
        ];

        $getEventsUrl = '/me/events/AQMkADAwATM3ZmYAZS0yMzQ0AC1kZAAyNy0wMAItMDAKAEYAAAMPu1LyiTQOR67ytP34ohG_BwCrnaIQ0IyDRK5Jo3KcjFOCAAACAQ0AAACrnaIQ0IyDRK5Jo3KcjFOCAAIy8UWVAAAA';

        $response = $graph->createRequest('PATCH', $getEventsUrl)
            ->attachBody($updateEvent)
            ->setReturnType(Model\Event::class)
            ->execute();

        return response()->json($response);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws GraphException
     * @throws GuzzleException
     */
    public function deleteEvent(Request $request): JsonResponse
    {
        if($request->event_id !== null) {
            $graph = $this->getGraph();

            $getEventsUrl = '/me/events/'.$request->event_id;
//            $getEventsUrl = '/me/events/AQMkADAwATM3ZmYAZS0yMzQ0AC1kZAAyNy0wMAItMDAKAVEACAgA2cKCgBSAAEYAAAIPu1LyiTQOR67ytP34ohG_BwCrnaIQ0IyDRK5Jo3KcjFOCAAACAQ0AAACrnaIQ0IyDRK5Jo3KcjFOCAAIy8UWaAAAAEA==';
//            $getEventsUrl = '/me/events/AQMkADAwATM3ZmYAZS0yMzQ0AC1kZAAyNy0wMAItMDAKAEYAAAMPu1LyiTQOR67ytP34ohG_BwCrnaIQ0IyDRK5Jo3KcjFOCAAACAQ0AAACrnaIQ0IyDRK5Jo3KcjFOCAAIy8UWZAAAA';

            $response = $graph->createRequest('DELETE', $getEventsUrl)
                ->setReturnType(Model\Event::class)
                ->execute();


            return response()->json($response);
        }

        return response()->json('No id');
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function createNewEvent(Request $request): JsonResponse
    {
        $request->validate([
            'eventSubject' => 'nullable|string',
            'eventAttendees' => 'nullable|string',
            'eventStart' => 'required|date',
            'eventEnd' => 'required|date',
            'eventBody' => 'nullable|string'
        ]);

        $viewData = $this->loadViewData();
        $graph = $this->getGraph();
        $attendeeAddresses = explode(';', $request->eventAttendees);
        $attendees = [];

        foreach($attendeeAddresses as $attendeeAddress)
        {
            array_push($attendees, [
                'emailAddress' => [
                    'address' => $viewData['userEmail']
                ],
                'type' => 'required'
            ]);
        }

        $newEvent = [
            'subject' => $request->eventSubject,
            'attendees' => $attendees,
            'start' => [
                'dateTime' => $request->eventStart,
                'timeZone' => $viewData['userTimeZone']
            ],
            'end' => [
                'dateTime' => $request->eventEnd,
                'timeZone' => $viewData['userTimeZone']
            ],
            'body' => [
                'content' => $request->eventBody,
                'contentType' => 'text'
            ]
        ];

        $response = $graph->createRequest('POST', '/me/events')
            ->attachBody($newEvent)
            ->setReturnType(Model\Event::class)
            ->execute();


        return response()->json($response);
    }

    private function getGraph(): Graph
    {
        $tokenCache = new TokenCache();
        $accessToken = $tokenCache->getAccessToken();
        $graph = new Graph();
        $graph->setAccessToken($accessToken);
        return $graph;
    }

}
