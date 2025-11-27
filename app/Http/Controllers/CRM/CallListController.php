<?php

namespace App\Http\Controllers\CRM;

use App\Events\MyEvent;
use App\Helpers\Helper;
use App\Models\CRM\CrmUserCompanies;
use App\Models\CRM\ToDoType;
use CurrentSeller;
use App\Http\Controllers\Controller;
use App\Jobs\CallListUploadJob;
use App\Models\CRM\CallList;
use App\Models\CRM\CallListCompany;
use App\Models\CRM\Company;
use App\Models\CRM\CrmUserCallLists;
use App\Models\CRM\Status;
use App\Models\Traits\UploadTrait;
use App\Models\User;
use Box\Spout\Common\Exception\IOException;
use Box\Spout\Common\Exception\UnsupportedTypeException;
use Box\Spout\Reader\Exception\ReaderNotOpenedException;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Rap2hpoutre\FastExcel\FastExcel;
use Validator;

/**
 * CallListController
 */
class CallListController extends Controller
{
    use UploadTrait;

    // TODO перенести в модель
    public const MOVE_TO_BACK_DEFAULT = 0;
    public const IN_PROGRESS_COMPANY = 1;
    public const IN_CUSTOMER_COMPANY = 1;

//    public  const UPDATE_STATUS = 'update status';
//    public  const EDIT_COMPANY = 'edit company';
//    public  const ASSIGN_NEW_SELLER_TO_COMPANY = 'assign new seller to company';
//    public  const DETACH_SELLER_FROM_COMPANY = 'detach seller from company';
//    public  const CHANGE_PRIMARY_SELLER = 'change primary seller';
//    public  const ADD_NEW_COMMENT = 'add new comment';
//    public  const EDIT_COMMENT = 'edit comment';
//    public  const DELETE_COMMENT = 'delete comment';
//    public  const ADD_NEW_CONTACT = 'add new contact';
//    public  const REMOVE_CONTACT = 'remove contact';
//    public  const UPDATE_CONTACT = 'update contact';
//    public  const UPLOAD_FILE = 'upload files';
//    public  const DELETE_FILE = 'delete file';

    // TODO передалть константы с переводами сохранять индексы массива переводов
    public  const UPDATE_STATUS = 'Uppdaterad status';
    public  const UPLOAD_IMPORT = 'Importerad';
    public  const IMPORT_MAIN_SYSTEM = 'Importerade admin cotsverige';
    public  const UPDATE_IMPORT = 'Uppdaterad import';
    public  const EDIT_COMPANY = 'Ändrad företag';
    public  const ASSIGN_NEW_SELLER_TO_COMPANY = 'Lagt till en ny AM';
    public  const DETACH_SELLER_FROM_COMPANY = 'Borttagen AM';
    public  const CHANGE_PRIMARY_SELLER = 'Ändrade primär AM';
    public  const ADD_NEW_COMMENT = 'Lagt till ny kommentar';
    public  const EDIT_COMMENT = 'Ändrad kommentar';
    public  const DELETE_COMMENT = 'Borttagen kommentar';
    public  const ADD_NEW_CONTACT = 'Lagt till en ny kontakt';
    public  const REMOVE_CONTACT = 'Borttagen kontakt';
    public  const UPDATE_CONTACT = 'Uppdaterade kontakt';
    public  const UPLOAD_FILE = 'Laddad upp fil';
    public  const DELETE_FILE = 'Borttagen fil';
    public  const ACTION_CREATE = 'Skapade';
    public  const ACTION_UPDATE = 'Uppdaterade';
    public  const ACTION_REMOVE = 'Borttagen';
    public  const STATUS_NEW = 'Utan status';
    public  const CREATE_TODO = 'Skapade ToDo';
    public  const UPDATE_TODO = 'Uppdaterad ToDo';
    public  const DELETE_TODO = 'Borttagen ToDo';


    /**
     * @var array
     */
    public $viewData = [];

    /**
     * @return Application|Factory|View|JsonResponse
     */
    public function index(Request $request)
    {
        //TODO вынести в одну переменную $companies $ids $status_list
        if($request->ajax()) {
            $companies = Company::with(['contacts','lastStatus','status'])->whereNull('deleted_at')->paginate(50);
            $ids = Company::pluck('id');
            $status_list = Status::where('is_custom', 1)->whereNull('trash')->get()->toArray();

            return response()->json([
                'companies' => $this->reformateCompany($companies),
                'ids' => $ids,
                'status_list' => $status_list,
                'pagination' => (string) $companies->links("pagination::bootstrap-4"), 201
            ]);
        } else {
            $this->viewData['callList'] = CallList::whereHas('companies')
                ->whereNull('archived_at')
                ->whereNull('delete_at')
                ->where('status', '=', 'user create')->orderBy('name')->get();
            $this->viewData['companies'] = Company::whereNull('deleted_at')->paginate(50);
            $this->viewData['statusList'] = Status::whereNull('trash')->get();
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

            $this->viewData['userLogin'] = CurrentSeller::user();
            $this->viewData['ids'] = Company::pluck('id');
            $this->viewData['types'] = ToDoType::all();
        }

        return view('crm.call_list.index', $this->viewData);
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
     * @return Application|Factory|View
     */
    public function callLists()
    {
        // TODO добавить имя кто загрузил лист или его создал +
        // TODO пагинация ?
        $this->viewData['callList'] = CallList::getCallListWhereHasCompanies();
        $this->viewData['callListDelete'] = CallList::whereHas('companies')->whereNotNull('delete_at')->get();
        $this->viewData['callListArchive'] = CallList::whereHas('companies')->whereNotNull('archived_at')->get();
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
        return view('crm.call_list.list', $this->viewData);
    }

    /**
     * @param Request $request
     * @return string
     */
    public function importExel(Request $request): string
    {
        $messages = [
            'importFile.mimes' => 'Mime type wrong, need xlsx document type',
            'importFile.required' => 'required file'
        ];
        $rules = [
            'importFile' => 'mimes:xlsx|required'
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if (!$validator->fails()) {
            $file = $request->file('importFile');
            $file->storeAs('public', $file->getClientOriginalName());
            $callList = CallList::create([
                'name' => $file->getClientOriginalName(),
                'status' => CallList::UPLOAD_LIST,
                'author_id' => CurrentSeller::user()->id
            ]);

            // TODO почему не работает с dispatch delay
            CallListUploadJob::dispatchAfterResponse($callList->id);

            return back();
        } else {
            return Redirect::back()->withErrors($validator);
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function saveNewCallList(Request $request): JsonResponse
    {
        if ($request->ajax()) {
            if($request->companies === null){
                return response()->json([
                    'failure' => __('crm.select_company'),
                ]);
            }

            if($request->sellers === null) {
                return response()->json([
                    'failure' => __('crm.valj_en_kund_select_seller'),
                ]);
            }

            if(CallList::isCallListCreated($request)) {
                return response()->json([
                    'failure' => __('crm.call_list_has_already_created'),
                ]);
            }

            $request->companies = (array) $request->companies;

            $callList = CallList::createCallList($request);

            foreach ($request->companies as $company) {
                $data[] = ['company_id' => $company,'call_list_id' => $callList->id];
            }

            CallListCompany::insert($data);

            if($request->sellers !== null) {
                foreach ($request->sellers as $sellers) {
                    if($sellers !== null) {
                        CrmUserCallLists::create([
                            'user_id' => $sellers,
                            'call_list_id' => $callList->id
                        ]);
                    }
                }
            }

            return response()->json([
                'success' => 'ok',
                'callList' => $callList
            ]);

        }

        return response()->json('Is not ajax query');
    }

    /**
     * @param Request $request
     */
    public function addCallListToAll(Request $request)
    {
        $callList = CallList::where('id', $request->callList['id'])->first();
        $output = '';
        $output .= '<div class="list-item-row">';
        $output .= '<div class="form-field mb-0 mr-2">';
        $output .= ' <input class="form-selector checked-call-list" id=' . $callList->id . ' type="checkbox"
                            value=' . $callList->id . '>';
        $output .= '<label class="form-label pl-3" for=' . $callList->id . '> </label>';
        $output .= '</div>';
        $output .= '<div class="list-item-row-body">';
        $output .= '<div class="list-title mr-2" style="color: #fff">' . $callList->name . '</div>';
        $output .= '<div class="list-text mr-2" style="color: #fff">' . $callList->created_at . '</div>';
        if (count($callList->users) === 1) {
            foreach ($callList->users as $user) {
                $output .= '<div class="list-text mr-2" style="color: #fff">' . $user->name ?? '-' . '</div>';
            }
        } elseif (count($callList->users) > 1) {
            $output .= '<div data-micromodal-toggle="modal-show-assigned-customers-list" data-id="' . $callList->id . '">';
            $output .= '<svg xmlns="http://www.w3.org/2000/svg" version="1.0" width="452.000000pt" height="452.000000pt" viewBox="0 0 452.000000 452.000000" preserveAspectRatio="xMidYMid meet" class="crm-img-svg-white replaced-svg">
<g transform="translate(0.000000,452.000000) scale(0.100000,-0.100000)" fill="#000000" stroke="none">
<path d="M820 3565 c-260 -59 -440 -282 -440 -547 0 -165 52 -292 164 -403 83 -82 145 -118 252 -145 366 -94 704 165 707 540 1 162 -51 291 -162 400 -73 73 -133 110 -226 141 -81 26 -212 33 -295 14z"></path>
<path d="M2141 3564 c-207 -44 -374 -202 -425 -400 -20 -78 -21 -222 -1 -297 46 -178 186 -328 363 -389 55 -19 88 -23 182 -23 94 0 127 4 182 23 177 61 317 211 363 389 19 73 19 222 0 293 -54 204 -220 361 -430 405 -86 18 -150 18 -234 -1z"></path>
<path d="M3476 3569 c-289 -48 -498 -335 -456 -627 28 -198 136 -351 305 -432 101 -49 182 -64 293 -57 205 13 381 130 466 310 200 422 -147 884 -608 806z"></path>
<path d="M925 2063 c-484 -42 -825 -224 -906 -484 -16 -51 -19 -93 -19 -270 0 -224 6 -256 53 -308 50 -54 84 -61 318 -61 222 0 259 5 310 42 60 45 63 60 70 343 6 219 10 272 27 338 31 113 102 244 178 326 35 38 64 72 64 75 0 6 -19 6 -95 -1z"></path>
<path d="M1977 2055 c-454 -55 -758 -232 -831 -484 -23 -78 -23 -455 -1 -509 21 -49 52 -81 100 -103 38 -18 88 -19 1015 -19 927 0 977 1 1015 19 48 22 79 54 100 103 22 54 22 431 -1 509 -90 308 -529 502 -1129 498 -88 -1 -209 -7 -268 -14z"></path>
<path d="M3525 2033 c104 -106 180 -236 217 -372 18 -65 21 -114 25 -331 5 -233 7 -258 25 -292 24 -41 58 -69 107 -86 22 -8 110 -12 250 -12 234 0 268 7 318 61 47 52 53 84 53 308 0 177 -3 219 -19 270 -83 267 -417 441 -935 486 l-79 7 38 -39z"></path>
</g>
</svg>';
            $output .= '</div>';
        } else {
            $output .= '<div class="list-text mr-2" style="color: #fff">Not assigned</div>';
        }
        $output .= '</div>';
        $output .= '</div>';
        $output .= '</div>';

        echo $output ?? '';
    }

    /**
     * @param Request $request]
     */
    public function addCallListMe(Request $request)
    {
        $callList = CallList::where('id', $request->callList['id'])->first();
        $userLogin = CurrentSeller::user();
        $output = '';
        foreach ($callList->users as $userList) {
            if ($userList->name == $userLogin->name) {
                $output .= '<div class="list-item-row">';
                $output .= '  <div class="form-field mb-0 mr-2">';
                $output .= '    <input class="form-selector checked-call-list" id="' . $callList->id . '" type="checkbox" value="' . $callList->id . '">';
                $output .= '    <label class="form-label pl-3" for=' . $callList->id . '> </label>';
                $output .= '  </div>';
                $output .= '  <div class="list-item-row-body">';
                $output .= '    <div class="list-title mr-2" style="color: #fff">' . $callList->name . '</div>';
                $output .= '    <div class="list-text mr-2" style="color: #fff">' . $callList->created_at . '</div>';
                if (count($callList->users) === 1) {
                    foreach ($callList->users as $user) {
                        $output .= '<div class="list-text mr-2" style="color: #fff">' . $user->name ?? '-' . '</div>';
                    }
                } elseif (count($callList->users) > 1) {
                    $output .= '<div data-micromodal-toggle="modal-show-assigned-customers-list" data-id="' . $callList->id . '">';
                    $output .= '<svg xmlns="http://www.w3.org/2000/svg" version="1.0" width="452.000000pt" height="452.000000pt" viewBox="0 0 452.000000 452.000000" preserveAspectRatio="xMidYMid meet" class="crm-img-svg-white replaced-svg">
<g transform="translate(0.000000,452.000000) scale(0.100000,-0.100000)" fill="#000000" stroke="none">
<path d="M820 3565 c-260 -59 -440 -282 -440 -547 0 -165 52 -292 164 -403 83 -82 145 -118 252 -145 366 -94 704 165 707 540 1 162 -51 291 -162 400 -73 73 -133 110 -226 141 -81 26 -212 33 -295 14z"></path>
<path d="M2141 3564 c-207 -44 -374 -202 -425 -400 -20 -78 -21 -222 -1 -297 46 -178 186 -328 363 -389 55 -19 88 -23 182 -23 94 0 127 4 182 23 177 61 317 211 363 389 19 73 19 222 0 293 -54 204 -220 361 -430 405 -86 18 -150 18 -234 -1z"></path>
<path d="M3476 3569 c-289 -48 -498 -335 -456 -627 28 -198 136 -351 305 -432 101 -49 182 -64 293 -57 205 13 381 130 466 310 200 422 -147 884 -608 806z"></path>
<path d="M925 2063 c-484 -42 -825 -224 -906 -484 -16 -51 -19 -93 -19 -270 0 -224 6 -256 53 -308 50 -54 84 -61 318 -61 222 0 259 5 310 42 60 45 63 60 70 343 6 219 10 272 27 338 31 113 102 244 178 326 35 38 64 72 64 75 0 6 -19 6 -95 -1z"></path>
<path d="M1977 2055 c-454 -55 -758 -232 -831 -484 -23 -78 -23 -455 -1 -509 21 -49 52 -81 100 -103 38 -18 88 -19 1015 -19 927 0 977 1 1015 19 48 22 79 54 100 103 22 54 22 431 -1 509 -90 308 -529 502 -1129 498 -88 -1 -209 -7 -268 -14z"></path>
<path d="M3525 2033 c104 -106 180 -236 217 -372 18 -65 21 -114 25 -331 5 -233 7 -258 25 -292 24 -41 58 -69 107 -86 22 -8 110 -12 250 -12 234 0 268 7 318 61 47 52 53 84 53 308 0 177 -3 219 -19 270 -83 267 -417 441 -935 486 l-79 7 38 -39z"></path>
</g>
</svg>';
                    $output .= '</div>';
                } else {
                    $output .= '      <div class="list-text mr-2" style="color: #fff">Not assigned</div>';
                }
                $output .= '  </div>';
                $output .= '</div>';


            }
        }

        echo $output ?? '';
    }

    /**
     * @param Request $request
     */
    public function addCallListNotAssign(Request $request)
    {
        $callList = CallList::where('id', $request->callList['id'])->first();
        $output = '';
        if (count($callList->users) === 0) {
            $output .= '<div class="list-item-row">';
            $output .= ' <div class="form-field mb-0 mr-2">';
            $output .= '   <input class="form-selector checked-call-list" id="' . $callList->id. '" type="checkbox" value="' . $callList->id. '">';
            $output .= '         <label class="form-label pl-3" for=' . $callList->id. '> </label>';
            $output .= ' </div>';
            $output .= ' <div class="list-item-row-body">';
            $output .= '   <div class="list-title mr-2" style="color: #fff">' . $callList->name. '</div>';
            $output .= '   <div class="list-text mr-2" style="color: #fff">' . $callList->created_at. '</div>';
            $output .= '   <div class="list-text mr-2" style="color: #fff">Not assigned</div>';
            $output .= ' </div>';
        }

        echo $output ?? '';
    }

    /**
     * @param Request $request
     * @return JsonResponse|void
     */
    public function addToCompanyToCreatedCallList(Request $request)
    {
        if ($request->ajax()) {
            if(empty($request->call_lists)) {
                return response()->json('Empty call list');
            }
            if(empty($request->companies)) {
                return response()->json('Empty companies');
            }
            if(empty($request->sellers)) {
                return response()->json('Empty sellers');
            }
            foreach ($request->call_lists as $call_list_id) {
                $callList = CallList::where('id', $call_list_id)->first();

                foreach ($request->companies as $company) {
                    CallListCompany::create([
                        'company_id' => $company,
                        'call_list_id' => $callList->id
                    ]);
                }

                foreach ($request->sellers as $sellers) {
                    CrmUserCallLists::create([
                        'user_id' => $sellers,
                        'call_list_id' => $callList->id
                    ]);
                }

                return response()->json([
                    'success' => 'ok'
                ]);
            }
        }

        return response()->json('Is not ajax query');
    }

    /**
     * @param $id
     */
    public function saveImportList($id)
    {
        ini_set('max_execution_time', '1200');

        $file = CallList::where('id', $id)->first();

        try {
             // TODO старые версии exel + валидация
            (new FastExcel())->import('storage/' . $file->name, function ($line) use ($file) {
                $orgNumber = substr_replace($line['Organisationsnummer'], '-', 6, 0);
                $checkCompany = Company::where('name', $line['Företagsnamn'])->where('org_number',
                    $orgNumber)->first();
                if ($checkCompany === null) {
                    $amount_of_workers = explode('-', $line['Antal anställda']);
                    $revenue = explode('-', $line['Omsättning']);

                    $str = ['> ', ' tkr'];
                    if(count($revenue) < 2) {
                        $max_revenue = str_replace($str,'', $revenue[0]);
                        $min_revenue = array_unshift($revenue, 0);

                    } else {
                        $max_revenue = str_replace($str,'', $revenue[1]);
                        $min_revenue = $revenue[0];
                    }

                    $data = [
                        'name' => $line['Företagsnamn'],
                        'status_id' => null,
                        'in_progress' => CallListController::MOVE_TO_BACK_DEFAULT,
                        'org_number' => $orgNumber,
                        'vat_number' => 'SE' . $line['Organisationsnummer'] . '01',
                        'phone' => $line['Telefon'],
                        'date_register' => $line['Reg.datum'],
                        'utd_adress' => $line['Utd.adress'],
                        'postnr_utd_adress' => $line['Postnr utd.adress'],
                        'postort_utd_adress' => $line['Postort utd.adress'],
                        'besoksadress' => $line['Besöksadress'],
                        'bes_postnr' => $line['Bes.postnr'],
                        'bes_postort' => $line['Bes.postort'],
                        'min_amount_of_workers' => trim($amount_of_workers[0] ?? 0),
                        'max_amount_of_workers' => trim($amount_of_workers[1] ?? 0),
                        'min_revenue' => trim($min_revenue) ?? 0,
                        'max_revenue' => trim($max_revenue) ?? 0,
                        'profit_before_tax' => $line['Resultat före skatt'] ?? 0,
                    ];

                    // TODO передалть мульти инсерт
                    $company = Company::create($data);

                    CallListCompany::create([
                        'company_id' => $company->id,
                        'call_list_id' => $file->id,
                    ]);

                    $this->userLog(
                        ['id' => $company->id],
                        ['company_name' => $line['Företagsnamn']],
                        'company',
                        CurrentSeller::user()->name,
                        CallListController::ACTION_CREATE,
                        CallListController::UPLOAD_IMPORT,
                        'company');
                }
            });

            event(new MyEvent('file is uploaded'));
        } catch (IOException | UnsupportedTypeException | ReaderNotOpenedException $e) {
            event(new MyEvent($e->getMessage()));
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse|void
     */
    public function assignCallList(Request $request)
    {
        // TODO убрать дубли асайна
        if ($request->ajax()) {
            if(empty($request->sellers)) {
                return response()->json([
                    'error' => 'empty sellers'
                ]);
            }

            if(empty($request->call_lists_ids)) {
                return response()->json([
                    'error' => 'empty call list'
                ]);
            }
            foreach ($request->sellers as $sellers) {
                foreach ($request->call_lists_ids as $call_lists_id) {
                    CrmUserCallLists::create([
                        'user_id' => $sellers,
                        'call_list_id' => $call_lists_id
                    ]);
                }
            }

            return response()->json([
                'success' => 'ok'
            ]);
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse|void
     */
    public function updateAssignCallList(Request $request)
    {
        if ($request->ajax()) {

            if(empty($request->call_list_id)) {
                return response()->json([
                    'error' => 'empty call list'
                ]);
            }

            $callList = CallList::find($request->call_list_id);

            $userAttached = [];
            $callList->users()->detach($callList->users);
            if(!empty($request->sellers_ids)) {
                foreach ($request->sellers_ids as $id) {
                    if (!in_array($id, $userAttached)) {
                        $userAttached[] = $id;
                    }
                }

                $callList->users()->attach($userAttached);
            }

            return response()->json([
                'success' => 'ok'
            ]);
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse|void
     */
    public function liveSearchCallList(Request $request)
    {
        if($request->ajax()) {
            $query = $request->get('query');
            if($query !== '') {
                $this->viewData['callList'] = CallList::whereHas('companies')
                    ->where('name','like', '%' . $query . '%')
                    ->whereNull('delete_at')
                    ->get();
            } else {
                $this->viewData['callList'] = CallList::whereHas('companies')->whereNull('delete_at')->get();
            }

            // TODO переделать через load
            foreach ($this->viewData['callList'] as &$list) {
                $list->userList = $list->users;
            }

            return response()->json(
                $this->viewData['callList'] ?? ['No data']
            );
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse|void
     */
    public function softDeleteCallList(Request $request)
    {
        if ($request->ajax()) {
            if ($request->call_list_id !== null) {
                CallList::where('id', $request->call_list_id)->update(['delete_at' => date("Y-m-d H:i:s")]);
                $callList = CallList::find($request->call_list_id);
                $callList->load('users');


                return response()->json([
                    'success' => 'ok',
                    'callList_id' => $request->call_list_id,
                    'callList' => $callList,
                ]);
            } elseif ($request->has('call_list_ids')) {
                CallList::whereIn('id', $request->call_list_ids)->update(['delete_at' => date("Y-m-d H:i:s")]);
                $callLists = CallList::with('users')->whereIn('id', $request->call_list_ids)->get();

                return response()->json([
                    'success' => 'ok',
                    'callList_ids' => $request->call_list_ids,
                    'callLists' => $callLists,
                ]);
            }
        }
    }
    /**
     * @param Request $request
     * @return JsonResponse|void
     */
    public function softArchiveCallList(Request $request)
    {
        if ($request->ajax()) {
            if ($request->call_list_id !== null) {
                CallList::where('id', $request->call_list_id)->update(['archived_at' => date("Y-m-d H:i:s")]);
                $callList = CallList::find($request->call_list_id);
                $callList->load('users');


                return response()->json([
                    'success' => 'ok',
                    'callList_id' => $request->call_list_id,
                    'callList' => $callList,
                ]);
            } elseif ($request->has('call_list_ids')) {
                CallList::whereIn('id', $request->call_list_ids)->update(['archived_at' => date("Y-m-d H:i:s")]);
                $callLists = CallList::with('users')->whereIn('id', $request->call_list_ids)->get();

                return response()->json([
                    'success' => 'ok',
                    'callList_ids' => $request->call_list_ids,
                    'callLists' => $callLists,
                ]);
            }
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse|void
     */
    public function returnCallList(Request $request)
    {
        if ($request->ajax()) {
            if ($request->call_list_id !== null) {
                CallList::where('id', $request->call_list_id)->update(['archived_at' => null]);
                $callList = CallList::find($request->call_list_id);
                $callList->load('users');

                return response()->json([
                    'success' => 'ok',
                    'callList_id' => $request->call_list_id,
                    'callList' => $callList,
                ]);
            } elseif ($request->has('call_list_ids')) {
                CallList::whereIn('id', $request->call_list_ids)->update(['archived_at' => null]);
                $callLists = CallList::with('users')->whereIn('id', $request->call_list_ids)->get();

                return response()->json([
                    'success' => 'ok',
                    'callList_ids' => $request->call_list_ids,
                    'callLists' => $callLists,
                ]);
            }
        }
    }
    /**
     * @param Request $request
     * @return JsonResponse|void
     */
    public function returnDeletedCallList(Request $request)
    {
        if ($request->ajax()) {
            if ($request->call_list_id !== null) {
                CallList::where('id', $request->call_list_id)->update(['delete_at' => null]);
                $callList = CallList::find($request->call_list_id);
                $callList->load('users');

                return response()->json([
                    'success' => 'ok',
                    'callList_id' => $request->call_list_id,
                    'callList' => $callList,
                ]);
            } elseif ($request->has('call_list_ids')) {
                CallList::whereIn('id', $request->call_list_ids)->update(['delete_at' => null]);
                $callLists = CallList::with('users')->whereIn('id', $request->call_list_ids)->get();

                return response()->json([
                    'success' => 'ok',
                    'callList_ids' => $request->call_list_ids,
                    'callLists' => $callLists,
                ]);
            }
        }
    }
}
