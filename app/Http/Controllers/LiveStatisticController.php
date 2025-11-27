<?php

namespace App\Http\Controllers;

use App\Helpers\ShippingColor;
use App\Services\LiveStatisticService;
use Illuminate\Http\Request;

/**
 * Class LiveStatisticController
 * @package App\Http\Controllers
 */
class LiveStatisticController extends Controller
{
    /**
     * @var LiveStatisticService
     */
    private $liveStatisticService;

    /**
     * LiveStatisticController constructor.
     * @param LiveStatisticService $liveStatisticService
     */
    public function __construct(LiveStatisticService $liveStatisticService)
    {
        $this->liveStatisticService = $liveStatisticService;
    }

    /**
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function stock()
    {
        $oofNavBar = false;
        return view('live.stats', [
            'oofNavBar' => $oofNavBar,
            'shippingColorMap' => ShippingColor::getShippingColorMap(),
            'shippingGroupColorMap' => ShippingColor::getShippingGroupColorMap(),
        ]);
    }

    /**
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function advanced()
    {
        return view('live.advanced', ['oofNavBar' => true]);
    }



    /**
     * @param Request $request
     * @return mixed
     */
    public function income(Request $request)
    {
        return $this->liveStatisticService->income($request->get('interval', 'day'));
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function lastOrders()
    {
        return $this->liveStatisticService->lastOrders();
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function passThrough(Request $request)
    {
        return $this->liveStatisticService->passThrough($request->get('comp'), $request->get('encoded'));
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function packed(Request $request)
    {
        return $this->liveStatisticService->packed($request->get('interval'));
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function createdOrders(Request $request)
    {
        return $this->liveStatisticService->createdOrders($request->get('interval'));
    }
    /**
     * @param Request $request
     * @return mixed
     */
    public function deliveredOrders(Request $request)
    {
        return $this->liveStatisticService->deliveredOrders($request->get('interval'));
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function ordersChart(Request $request)
    {
        return $this->liveStatisticService->ordersChart($request->get('interval'));
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function deliveriesChart(Request $request)
    {
        return $this->liveStatisticService->deliveriesChart($request->get('interval', 'day'));
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function sellers(Request $request)
    {
        $oofNavBar = true;
        return view('live.sellers', ['oofNavBar' => $oofNavBar]);
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function getSellers(Request $request)
    {
        return $this->liveStatisticService->getSellerStats(
            $request->get('interval', 'day'),
            $request->get('startDate', null),
            $request->get('endDate', null)
        );
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function sellersReport(Request $request)
    {
        return $this->liveStatisticService->getSellersChartData(
            $request->get('interval', 'day'),
            $request->get('startDate', null),
            $request->get('endDate', null)
        );
    }

    /**
     * @param Request $request
     * @return array[]
     */
    public function typeOrders(Request $request)
    {
        return $this->liveStatisticService->getTypeOfOrders($request->get('interval', 'day'));
    }

    public function stockLive()
    {
        $oofNavBar = true;
        return view('live.lastOrdersList', [
            'oofNavBar' => $oofNavBar,
            'shippingColorMap' => ShippingColor::getShippingColorMap(),
            'shippingGroupColorMap' => ShippingColor::getShippingGroupColorMap(),
        ]);
    }
}
