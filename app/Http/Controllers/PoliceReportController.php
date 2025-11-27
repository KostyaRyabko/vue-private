<?php
declare(strict_types=1);


namespace App\Http\Controllers;

use App\Exceptions\ApiService\ApiTokenExpired;
use App\Services\ApiService;
use App\Services\CustomerService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use App\Models\PoliceReport;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Validation\Rules\RequiredIf;
use Validator;

/**
 * Class PoliceReportController
 * @package App\Http\Controllers
 */
class PoliceReportController extends Controller
{

    /**
     * @var CustomerService
     */
    private $customerService;

    /**
     * @var ApiService
     */
    private $apiService;

    /**
     * @var PoliceReport
     */
    private $policeReport;

    /**
     * @var array
     */
    public $viewData = [];

    public function __construct(ApiService $apiService, CustomerService $customerService, PoliceReport $policeReport)
    {
        $this->apiService = $apiService;
        $this->customerService = $customerService;
        $this->policeReport = $policeReport;
    }

    public function exportTranslatesCsv() {

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="exported.csv";');
        $svTranslates = require_once  '../resources/lang/sv/police.php';


        $translatesFinal = [];

        $fp = fopen('php://output', 'wb');
        fputcsv($fp, ['KEY', 'SV', 'EN', 'PL', 'RU']);
        foreach ($this->array_keys_multi($svTranslates) as $key => $data) {
            fputcsv($fp, [$key, $data['svTranslates'], $data['enTranslates'], $data['plTranslates'], $data['ruTranslates']]);
        }
        fclose($fp);

        die;
    }

    public function array_keys_multi(array $array, $keyMain = '')
    {
        $svTranslates = require  '../resources/lang/sv/police.php';
        $enTranslates = require  '../resources/lang/en/police.php';
        $plTranslates = require  '../resources/lang/pl/police.php';
        $ruTranslates = require  '../resources/lang/ru/police.php';
        $keys = array();
        $langs = [
            'enTranslates', 'plTranslates', 'ruTranslates'
        ];
        foreach ($array as $key => $value) {

            $throwingKey = '';
            if (empty($keyMain)) {
                $throwingKey = $key;
            } else {
                $throwingKey .= $keyMain . '.' . $key;
            }


            if (is_array($value)) {
                $keys = array_merge($keys, $this->array_keys_multi($value, $throwingKey));
            } else {
                $keys[$throwingKey] = [
                    'svTranslates' => $value
                ];
                $listedKeys = explode('.', $throwingKey);

                foreach ($langs as $item) {
                    if (count($listedKeys) == 1) {
//                        var_dump($listedKeys[0]);
                        $keys[$throwingKey][$item] = isset($$item[$listedKeys[0]]) ? $$item[$listedKeys[0]] : '';
                    } else if (count($listedKeys) == 2) {
//                        isset($$item[$listedKeys[0]][$listedKeys[1]]) ? var_dump($$item[$listedKeys[0]][$listedKeys[1]]) : '';
                        $keys[$throwingKey][$item] = isset($$item[$listedKeys[0]][$listedKeys[1]]) ? $$item[$listedKeys[0]][$listedKeys[1]] : '';
                    } else if (count($listedKeys) == 3) {
//                        isset($$item[$listedKeys[0]][$listedKeys[1]][$listedKeys[2]]) ? var_dump($$item[$listedKeys[0]][$listedKeys[1]][$listedKeys[2]]) : '';
                        $keys[$throwingKey][$item] = isset($$item[$listedKeys[0]][$listedKeys[1]][$listedKeys[2]]) ? $$item[$listedKeys[0]][$listedKeys[1]][$listedKeys[2]] : '';
                    }
                }
            }
        }
        unset($svTranslates);
        unset($enTranslates);
        unset($ruTranslates);
        unset($plTranslates);
        return $keys;
    }
    /**
     * @return Application|Factory|View
     */
    public function index()
    {
        $row = $this->getLastUserRow();

        if ($row === null || (isset($row->status) && ($row->status === null || $row->status === 'send-report-finish'))) {
            $user = getUSerData();
            $newReport = new PoliceReport();
            $newReport->user_id = $user['user_id'];
            $newReport->user_type = $user['user_type'];
            $newReport->created_at = date("Y-m-d H:i:s");
            $newReport->save();
        }
        return view('police-report.index', ['step' => 0]);
    }

    /**
     * @return Application|Factory|View
     * @throws ApiTokenExpired
     */
    public function showObjects()
    {
        $user = getUSerData();
        $row = $this->getLastUserRow();

        if ($row === null) {
            $this->policeReport->user_id = $user['user_id'];
            $this->policeReport->user_type = $user['user_type'];
            $this->policeReport->status = 'chosen-object';
            $this->policeReport->created_at = date("Y-m-d H:i:s");
            $this->policeReport->save();
        } else {
            $row->user_id = $user['user_id'];
            $row->object_id = null;
            $row->product_list = null;
            $row->user_type = $user['user_type'];
            $row->status = 'chosen-object';
            $row->created_at = date("Y-m-d H:i:s");
            $row->update();
        }

        $this->viewData['object_list'] = $this->customerService->getFilteredObjects();
        $this->viewData['step'] = 1;
        return view('police-report.chosen-object', $this->viewData);
    }

    /**
     * @param Request $request
     * @return Application|JsonResponse|RedirectResponse|Redirector
     */
    public function saveObject(Request $request)
    {
        $messages = [

        ];
        $rules = [
            'id' => 'required',
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if (!$validator->fails()) {
            $row = $this->getLastUserRow();
            $row->object_id = $request->id;
            $row->created_at = date("Y-m-d H:i:s");
            $row->update();
            return redirect(route(locale() . '.chosen-products'));
        } else {
            return Redirect::back()->withErrors($validator);
        }
    }


    /**
     * @return Application|Factory|View
     * @throws ApiTokenExpired
     */
    public function showProduct()
    {
        $row = $this->getLastUserRow();
        if($this->checkObject($row)) {
            return redirect(route(locale() . '.chosen-object'));
        };
        $dateFrom = now()->format('Y-m-d');
        $dateTo = now()->format('Y-m-d');

        [$objectInfo] = $this->customerService->getObjectInfo($row->object_id, $dateFrom, $dateTo);

        $this->viewData['tools'] = $objectInfo['possibleReturn']['tools'];
        $this->viewData['loans'] = $objectInfo['possibleReturn']['loan'];
        $this->viewData['objectId'] = $row->object_id;
        $storedData = [];

        if (Cookie::get('store_for_workspace') == $row->object_id) {
            $storedData = json_decode($row->product_list ?? '', true);
            $loansList = [];
            $toolsList = [];
            foreach ($storedData['loans'] ?? [] as $loan) {
                $loansList[$loan['id']] = $loan['amount'];
            }
            foreach ($storedData['tools'] ?? [] as $tool) {
                $toolsList[$tool['id']] = true;
            }
            $storedData = [
                'customs' => $storedData['customs'] ?? [],
                'tools' => $toolsList,
                'loans' => $loansList
            ];
        } else {
            Cookie::unqueue('store_for_workspace');
        }
        $this->viewData['storedObjets'] = $storedData;


        $row->status = 'chosen-products';
        $row->created_at = date("Y-m-d H:i:s");
        $row->save();
        $this->viewData['row_id'] = $row->id;
        $this->viewData['step'] = 2;
        return view('police-report.chosen-product', $this->viewData);
    }

    /**
     * @param Request $request
     * @return Application|RedirectResponse|Redirector
     */
    public function saveProducts(Request $request)
    {
        $row = $this->getLastUserRow();
        $ids = [];
        $products = [];

        $messages = [
            'products.*.*.amount' => __('custom_validation.police_report_total_amount')
        ];
        $rules = [
            'products.*.*.amount' => 'numeric|min:1',
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $spacesValid = true;
        if (isset($request->customselected) && isset($request->customselected['manufacturer'])) {
            foreach ($request->customselected['manufacturer'] as $key => $manuf) {
                $products['customs'][] = [
                    'manufacturer' => $manuf,
                    'model' => $request->customselected['model'][$key],
                    'serial' => $request->customselected['serial'][$key],
                    'price' => $request->customselected['price'][$key],
                    'owner' => $request->customselected['owner'][$key]
                ];
            }
        }

        if (isset($request->products['loan']) && isset($request->products['loan']['ids'])) {
            foreach ($request->products['loan']['ids'] as $id) {
                $ids[] = $id;
                $products['loans'][] = [
                    'id' => $id,
                    'amount' => $request->products['loan'][$id]['amount']
                ];
            }
        }

        if (isset($request->products['tools'])) {
            foreach ($request->products['tools'] as $id) {
                $ids[] = $id;
                $products['tools'][] = [
                    'id' => $id,
                ];
            }
        }

        Cookie::queue('store_for_workspace', $row->object_id, 30);

        $row->product_list = $products !== [] ? json_encode($products) : null;
        $row->status = 'chosen-list-product';
        $row->created_at = date("Y-m-d H:i:s");
        $row->update();

        $rules = [
            'customselected.model.*' => 'required',
            'customselected.manufacturer.*' => 'required',
            'customselected.price.*' => 'required',
            'customselected.owner.*' => 'required'
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        return redirect(route(locale() . '.chosen-list-product'));
    }

    /**
     * @return Application|RedirectResponse|Redirector
     */
    public function deleteRepost()
    {
        $row = $this->getLastUserRow();
        if($row !== null) {
            PoliceReport::destroy($row->id);
        }

        return redirect(route(locale() . '.customer-objects'));
    }

    /**
     * @return Application|Factory|View
     * @throws ApiTokenExpired
     */
    public function showChosenListProduct()
    {
        $row = $this->getLastUserRow();
        if($this->checkObject($row)) {
            return redirect(route(locale() . '.chosen-object'));
        }

        if($this->checkProduct($row)) {
            return redirect(route(locale() . '.chosen-products'));
        }

        $product = json_decode($row->product_list ?? '');
        $ids = [];
        $loansAmount = [];

        $dateFrom = now()->format('Y-m-d');
        $dateTo = now()->format('Y-m-d');

        [$objectInfo] = $this->customerService->getObjectInfo($row->object_id, $dateFrom, $dateTo);

        $toolsList = $objectInfo['possibleReturn']['tools'];
        $loansList = $objectInfo['possibleReturn']['loan'];

        if (isset($product->tools)) {
            foreach ($product->tools as $id) {
                $ids[] = $id->id;
            }
        }

        if (isset($product->loans)) {
            foreach ($product->loans as $id) {
                $ids[] = $id->id;
                $loansAmount[$id->id] = $id->amount;
            }
        }


        $row->status = 'chosen-list-product';
        $row->created_at = date("Y-m-d H:i:s");
        $row->save();

        $this->viewData['tools'] = $toolsList;
        $this->viewData['loans'] = $loansList;
        $itemApi = $this->apiService->getItemsData(session('token'), $ids);
        $productsFinal = [];

        foreach ($itemApi as $ia) {
            $productsFinal[$ia->id] = $ia;
        }
        $this->viewData['order'] = $ids;
        $this->viewData['products'] = $productsFinal;

        if (isset($product->customs) && !empty($product->customs)) {
            $this->viewData['customs'] = $product->customs;
        }
        $this->viewData['step'] = 3;
        $this->viewData['storedData'] = $loansAmount;
        return view('police-report.product-list', $this->viewData);
    }

    /**
     * @return Application|Factory|View
     */
    public function report()
    {
        $row = $this->getLastUserRow();
        if($this->checkObject($row)) {
            return redirect(route(locale() . '.chosen-object'));
        }

        if($this->checkProduct($row)) {
            return redirect(route(locale() . '.chosen-products'));
        }
        $row->status = 'report';
        $row->save();

        $this->viewData['filesSelected'] = [];
        if (Cookie::get('store_for_workspace') == $row->object_id && !empty($row->files)) {
            $this->viewData['filesSelected'] = json_decode($row->files, true)['image'];
        }
        $this->viewData['step'] = 4;
        return view('police-report.upload-files', $this->viewData);
    }

    /**
     * @return Application|Factory|View
     * @throws ApiTokenExpired
     */
    public function insurance()
    {
        $userData = $this->apiService->getUserInfo(session('token'));
        $userName = explode(' ', $userData->name);
        $this->viewData['firstName'] = $userName[0] ?? '';
        $this->viewData['lastName'] = $userName[1] ?? '';
//        list($this->viewData['firstName'], $this->viewData['lastName']) = explode(' ', $userData->name);
        $this->viewData['userEmail'] = $userData->email;
        $this->viewData['userPhone'] = $userData->phone;
        $this->viewData['step'] = 5;
        $row = $this->getLastUserRow();
        if($this->checkObject($row)) {
            return redirect(route(locale() . '.chosen-object'));
        }

        if($this->checkProduct($row)) {
            return redirect(route(locale() . '.chosen-products'));
        }

        $row->status = 'insurance';
        $row->created_at = date("Y-m-d H:i:s");
        $row->save();

        return view('police-report.insurance', $this->viewData);
    }

    /**
     * @param Request $request
     * @return Application|RedirectResponse|Redirector
     * @throws ApiTokenExpired
     */
    public function saveInsuranceData(Request $request)
    {
        $messages = [
            'subject.required' => __('custom_validation.required'),
            'user_phone.required' => __('custom_validation.required'),
            'what_happened.required' => __('custom_validation.required'),
            'type_of_lock.required' => __('custom_validation.required'),
            'date_1' => __('custom_validation.required'),
            'date_2' => __('custom_validation.required'),
            'time_1' => __('custom_validation.required'),
            'time_2' => __('custom_validation.required'),
            'place_camera.required' => __('custom_validation.required'),
            'witnesses.required' => __('custom_validation.required'),
            'affected_by_the_burglary.required' => __('custom_validation.required'),
            'important_information.required' => __('custom_validation.required'),
            'social_security_number.required' => __('custom_validation.required'),
            'social_security_number.min' => 'AÅÅÄAMMDDXXXX 12 siffror',
            'social_security_number.max' => 'AÅÅÄAMMDDXXXX 12 siffror',
        ];
        $rules = [
            'subject' => 'required',
            'user_phone' => 'required',
            'what_happened' => 'required',
            'date_1' => 'required',
            'date_2' => 'required',
            'time_1' => 'required',
            'time_2' => 'required',
            'place_camera' => 'required',
            'witnesses' => 'required',
            'affected_by_the_burglary' => 'required',
            'important_information' => 'required',
            'type_of_lock' => 'required',
            'social_security_number' => 'required|min:12|max:12',
        ];

        if((bool)$request->affected_by_the_burglary) {
            $messages += ['affected_by_the_burglary_text_area.required' => __('custom_validation.required')];
            $rules += ['affected_by_the_burglary_text_area' => 'required'];
        }

        $row = $this->getLastUserRow();
        $validator = Validator::make($request->all(), $rules, $messages);

        if (!$validator->fails()) {
            $row->subject = $request->another_variant ?? $request->subject;
            $row->first_name = $request->first_name ?? '';
            $row->last_name = $request->last_name ?? '';
            $row->user_phone = $request->user_phone;
            $row->user_email = $request->e_post ?? '';
            $row->user_personal_number = $request->social_security_number ?? '';
            $row->what_happened = $request->what_happened;
            $row->traces_of_crime = $request->traces_of_crime;
            $row->description_of_the_offender = $request->description_of_the_offender;
            $row->date_from = $request->date_1 . ' ' . $request->time_1;
            $row->date_now = $request->date_2 . ' ' . $request->time_2;
            $row->district = $request->another_variant_district ?? $request->district;
            $row->place_camera = $request->place_camera;
            $row->witnesses = (bool)$request->witnesses;
            $row->important_information = (bool)$request->important_information;
            $row->witnesses_text_area = $request->witnesses_text_area ?? '';
            $row->important_information_text_area = $request->important_information_text_area ?? '';
            $row->type_of_lock = $request->type_of_lock ?? '';
            $row->affected_by_the_burglary = (bool)$request->affected_by_the_burglary;
            $row->affected_by_the_burglary_text_area = $request->affected_by_the_burglary_text_area ?? '';
            $row->update();

            // $checkReturnDate = $this->apiService->checkDate($row->toArray());
            $checkReturnDate = []; // @todo enable check return date after fixing date logic

            if (!empty($checkReturnDate)) {
                return  redirect(route(locale() . '.insurance'))->with(['checkReturnDate' => $checkReturnDate]);
            } else {
                $this->apiService->sendPoliceReport($row->toArray());
                Cookie::unqueue('store_for_workspace');
                return redirect(route(locale() . '.police-report-finish'));
            }

        } else {
            return Redirect::back()->withErrors($validator);
        }


    }

    /**
     * @return Application|Factory|View
     * @throws ApiTokenExpired
     */
    public function policeReportFinish()
    {
        $this->viewData['valid'] = 'Police report succese';
        $row = $this->getLastUserRow();

        $product = json_decode($row->product_list ?? '');
        $this->viewData['hasCustoms'] = (isset($product->customs) && !empty($product->customs)) ? true : false;

        $row->status = 'send-report-finish';
        $row->updated_at = date("Y-m-d H:i:s");
        $row->update();
        return view('police-report.police-report-finish', $this->viewData);
    }


    /**
     * @param Request $request
     * @return Application|Factory|Redirector|RedirectResponse|View
     */
    public function uploadPoliceReport(Request $request)
    {
        return $this->loadAndRedirect($request, '.insurance');
    }

    /**
     * @param Request $request
     * @return Application|Factory|Redirector|RedirectResponse|View
     */
    public function uploadPoliceReportBack(Request $request)
    {
        return $this->loadAndRedirect($request, '.chosen-list-product');
    }

    /**
     * @param Request $request
     * @param string $redirectRoute
     * @return Application|RedirectResponse|Redirector
     */
    private function loadAndRedirect(Request $request, string $redirectRoute)
    {
        if ($redirectRoute === '.chosen-list-product' && empty($request->file('report_files'))) {
            return redirect(route(locale() . $redirectRoute));
        }

        if ($request->cause === null) {
            $messages = [
                'report_files.*.max' => __('custom_validation.file_max')
            ];
            $rules = [
                'report_files' => 'required',
                'report_files.*' => 'mimes:png,jpeg,jpg|max:5000',
            ];
            if (isset($request->stored_files)) {
                $rules = [];
            }
        } else {
            $messages = [
                'cause.required' => __('custom_validation.required'),
            ];
            $rules = [
                'cause' => 'required|string',
            ];
        }
        $validator = Validator::make($request->all(), $rules, $messages);

        if (!$validator->fails()) {
            $row = $this->policeReport::where('id', $this->getLastUserRow()->id)->first();
            if ($request->cause === null) {
                if (!isset($request->stored_files) || empty($request->stored_files)) {
                    foreach ($request->file('report_files') as $file) {
                        $name = Str::snake(time() . '-' . $file->getClientOriginalName());
                        $file->move(storage_path() . '/app/public/police_report/', $name);

                        $data['image'][] = [
                            'file_path' => \Storage::disk('public')->url('/police_report/' . $name),
                            'file_name' => $name
                        ];
                    }
                    $row->files = json_encode($data);
                }
                $row->cause = null;
            } else {
                $row->cause = $request->cause === 'on' ? 'Ja' : 'Ney';
                $row->files = null;
            }

            $row->status = 'upload-report';
            $row->created_at = date("Y-m-d H:i:s");
            $row->update();

            return redirect(route(locale() . $redirectRoute));
        } else {
            return Redirect::back()->withErrors($validator);
        }
    }

    /**
     * @return mixed
     */
    private function getLastUserRow()
    {
        $user = getUSerData();
        return $this->policeReport::where('user_id', $user['user_id'])
            ->where('user_type', $user['user_type'])
            ->where('status', '!=', 'send-report-finish')
            ->orWhereNull('status')
            ->whereNull('updated_at')
            ->orderBy('created_at', 'desc')
            ->first();
    }

    /**
     * @param $data
     * @return bool
     */
    public function checkObject($data): bool
    {
        if($data->object_id === null) {
            $data->status = 'chosen-object';
            $data->save();
            return true;
        }

        return false;
    }

    /**
     * @param $data
     * @return bool
     */
    public function checkProduct($data): bool
    {
        if($data->product_list === null) {
            $data->status = 'chosen-products';
            $data->save();
            return true;
        }

        return false;
    }
}
