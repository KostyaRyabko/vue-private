<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\ApiService\ApiTokenExpired;
use App\Exceptions\ApiService\CreateOrderException;
use App\Models\MeetCalendar;
use App\Models\SpecialUsers;
use App\Services\SellerService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\{Factory, View};
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Services\ApiService;

/**
 * Class MeetCalendarController
 * @package App\Http\Controllers
 */
class MeetCalendarController extends Controller
{

    /**
     * @var ApiService
     */
    private $apiService;

    /**
     * @var SellerService
     */
    private $sellerService;

    /**
     * MeetCalendarController constructor.
     * @param ApiService $apiService
     * @param SellerService $sellerService
     */
    public function __construct(ApiService $apiService, SellerService $sellerService)
    {
        $this->apiService = $apiService;
        $this->sellerService = $sellerService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return Application|Factory|View
     */
    public function index(Request $request)
    {
        if ($request->get('userid')) {
            $userId = (int)$request->get('userid') / 1024;
            $user = SpecialUsers::where('id', $userId)->first();

            if((int)$userId === 9) {
                $havePartner = true;
            }
        }

        return view('calendar.index', [
            'user' => $user ?? [],
            'havePartner' => $havePartner ?? false
        ]);
    }

    /**
     * @param Request $request
     * @return Application|RedirectResponse|Redirector
     * @throws CreateOrderException
     * @throws ApiTokenExpired
     */
    public function saveMeet(Request $request)
    {
        $token = 'F1B9C679-464C-C21A-C4E0-612972B356AE';
        $meet = MeetCalendar::where('special_user_id', $request->post('special_user_id'))->first();
        if($meet === null ){
            $meet = new MeetCalendar();
            $meet->meet_time = $request->post('meet_calendar');
            $meet->special_user_id = $request->post('special_user_id');
            $meet->save();
        } else {
            $meet->meet_time = $request->post('meet_calendar');
            $meet->special_user_id = $request->post('special_user_id');
            $meet->update();
        }

        $this->apiHack($token);
        $this->apiService->dataSpecialUser(
            $token,
            SpecialUsers::where('id', $request->get('special_user_id'))->first()->toArray(),
            MeetCalendar::where('special_user_id', $request->get('special_user_id'))->first()->toArray()
        );

        return redirect(route(locale() . '.success-meet'));
    }

    /**
     * @param $token
     * @throws ApiTokenExpired
     */
    private function apiHack($token)
    {
        session()->put('token', $token);
        $seller = new SellerController($this->sellerService);
        $this->sellerService->getCustomers();
        $seller->setCustomer(1);
        $this->sellerService->setCustomerInfo();
    }

    /**
     * @return Application|Factory|View
     * @throws ApiTokenExpired
     */
    public function createQRCodeForUser()
    {
        $this->apiHack('F1B9C679-464C-C21A-C4E0-612972B356AE');
        $users = SpecialUsers::all();
        $domain = env('APP_URL', 'https://cotsverige.se/') . 'meet-calendar';

        foreach ($users as $user) {
            $userId = $user['id'] * 1024;
                SpecialUsers::where('id', $user['id'])->update(['qr_code' => "qrcode{$user['id']}.png"]);
                QrCode::size(500)
                    ->format('png')
                    ->generate($domain . "?userid={$userId}", storage_path("app/public/qrcode{$user['id']}.png"));
        }

        return view('calendar.success-meet');
    }

    /**
     * @return Application|Factory|View
     */
    public function showUserQrCode()
    {
        return view('calendar.show-qr-code', [
            'users' => SpecialUsers::all() ?? [],
        ]);
    }

    //TODO delete after use
    /**
     * for single use, dont use any more
     */
    public function updateOneUser()
    {
        SpecialUsers::where('company_name', 'LA-gruppen AB')
            ->update([
                'user_phone' => '073-514 35 00 Petter Löfqvist, 073-514 35 01 Björn Andersson',
                'user_email' => 'petter.lofqvist@tenet.se Petter Löfqvist, bjorn.andersson@tenet.se Björn Andersson',
                'company_name' => 'TENET'
            ]);
    }

    /**
     * @return Application|Factory|View
     */
    public function successMeet()
    {
        return view('calendar.success-meet');
    }

}
